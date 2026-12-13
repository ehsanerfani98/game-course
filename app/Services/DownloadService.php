<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseFile;
use App\Models\DownloadLog;
use App\Models\DownloadPermission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * منطق مجوز دانلود: صدور، تمدید، تولید لینک امن و شمارش مصرف
 */
class DownloadService
{
    /** لینک دانلود موقت و امضاشده */
    public function signedUrl(CourseFile $file, int $ttlMinutes = null): string
    {
        $ttl = max(1, $ttlMinutes ?? (int) config('services.downloads.link_ttl', 15));

        return \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'download.file',
            now()->addMinutes($ttl),
            ['file' => $file->id]
        );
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

    /** ثبت یک دانلود: قفل ردیف، بازبررسی سهمیه/انقضا و شمارش مصرف (ضد رقابت) */
    public function consume(DownloadPermission $permission, CourseFile $file, Request $request): bool
    {
        return DB::transaction(function () use ($permission, $file, $request) {
            // قفل انحصاری ردیف مجوز برای جلوگیری از رد شدن سهمیه در درخواست‌های هم‌زمان
            $locked = DownloadPermission::whereKey($permission->id)->lockForUpdate()->first();

            if (! $locked || ! $locked->isUsable()) {
                return false;
            }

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
