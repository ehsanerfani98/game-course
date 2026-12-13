<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseFile;
use App\Models\DownloadLog;
use App\Models\DownloadPermission;
use App\Models\PermissionFileUsage;
use App\Models\User;
use App\Settings\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * منطق مجوز دانلود: صدور، تمدید، تولید لینک امن و شمارش مصرف
 */
class DownloadService
{
    /** لینک دانلود موقت و امضاشده (اعتبار از تنظیمات سایت) */
    public function signedUrl(CourseFile $file, int $ttlMinutes = null): string
    {
        $ttl = max(1, $ttlMinutes ?? (int) app(SiteSettings::class)->download_link_ttl_minutes);

        return \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'download.file',
            now()->addMinutes($ttl),
            ['file' => $file->id]
        );
    }

    /** اعتبار لینک دانلود بر اساس تنظیمات */
    public function linkTtlMinutes(): int
    {
        return max(1, (int) app(SiteSettings::class)->download_link_ttl_minutes);
    }

    /** صدور یا بازصدور مجوز برای کاربر */
    public function issue(User $user, Course $course, ?int $days, ?int $maxDownloads, ?string $note = null, ?User $grantedBy = null): DownloadPermission
    {
        return DB::transaction(function () use ($user, $course, $days, $maxDownloads, $note, $grantedBy) {
            $permission = DownloadPermission::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['used_downloads' => 0, 'status' => 'active', 'note' => $note]
            );

            $permission->expires_at = $days !== null && $days > 0
                ? now()->addDays($days)
                : null;

            $permission->max_downloads = $maxDownloads !== null && $maxDownloads > 0
                ? $maxDownloads
                : null;

            $permission->status = 'active';
            $permission->note = $note;
            $permission->granted_by = $grantedBy?->id;
            $permission->save();

            return $permission;
        });
    }

    /** تمدید تاریخ انقضا از جدیدترین تاریخ (الان یا انقضای فعلی) */
    public function extend(DownloadPermission $permission, int $days, ?User $grantedBy = null): DownloadPermission
    {
        $base = ($permission->expires_at && $permission->expires_at->isFuture())
            ? $permission->expires_at
            : now();

        $permission->expires_at = $base->copy()->addDays($days);
        $permission->granted_by = $grantedBy?->id ?? $permission->granted_by;
        $permission->save();

        return $permission;
    }

    /** ثبت یک دانلود: قفل ردیف، بازبررسی مجوز و سهمیه همان فایل و شمارش مصرف (ضد رقابت) */
    public function consume(DownloadPermission $permission, CourseFile $file, Request $request): bool
    {
        return DB::transaction(function () use ($permission, $file, $request) {
            // قفل انحصاری ردیف مجوز برای جلوگیری از رد شدن سهمیه در درخواست‌های هم‌زمان
            $locked = DownloadPermission::whereKey($permission->id)->lockForUpdate()->first();

            if (! $locked || ! $locked->isUsable()) {
                return false;
            }

            // سهمیه دانلود برای هر لینک/فایل به‌صورت جداگانه بررسی و شمارش می‌شود
            PermissionFileUsage::firstOrCreate(
                ['permission_id' => $locked->id, 'file_id' => $file->id],
                ['used_downloads' => 0]
            );

            $usage = PermissionFileUsage::where('permission_id', $locked->id)
                ->where('file_id', $file->id)
                ->lockForUpdate()
                ->first();

            if ($locked->max_downloads !== null && $usage->used_downloads >= $locked->max_downloads) {
                return false;
            }

            $usage->increment('used_downloads');

            // شمارنده کل مجوز فقط برای آمار نگه داشته می‌شود
            $locked->increment('used_downloads');

            $file->increment('downloads_count');

            DownloadLog::create([
                'user_id' => $locked->user_id,
                'course_id' => $locked->course_id,
                'file_id' => $file->id,
                'ip' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 511),
            ]);

            return true;
        });
    }
}
