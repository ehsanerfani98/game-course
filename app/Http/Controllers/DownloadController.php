<?php

namespace App\Http\Controllers;

use App\Models\CourseFile;
use App\Models\DownloadPermission;
use App\Services\DownloadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DownloadController extends Controller
{
    public function __construct(private readonly DownloadService $downloads) {}

    /** دانلود فایل با لینک امضاشده - بررسی مجوز، انقضا و شمارنده */
    public function show(Request $request, CourseFile $file): Response
    {
        $user = $request->user();

        $permission = DownloadPermission::where('user_id', $user->id)
            ->where('course_id', $file->course_id)
            ->first();

        if (! $permission || ! $permission->isUsable()) {
            return response()->view('errors.download-denied', [
                'reason' => match (true) {
                    $permission && $permission->status->value === 'revoked' => 'دسترسی این دوره برای شما لغو شده است.',
                    $permission && $permission->isExpired() => 'دسترسی شما به این دوره منقضی شده است. برای تمدید با پشتیبانی در تماس باشید.',
                    default => 'شما مجوز دانلود این فایل را ندارید.',
                },
            ], 403);
        }

        if (! $this->downloads->consume($permission, $file, $request)) {
            $permission->refresh();

            return response()->view('errors.download-denied', [
                'reason' => match (true) {
                    $permission->status->value === 'revoked' => 'دسترسی این دوره برای شما لغو شده است.',
                    $permission->isExpired() => 'دسترسی شما به این دوره منقضی شده است. برای تمدید با پشتیبانی در تماس باشید.',
                    ! $permission->hasQuotaFor($file) => 'سهمیه دانلود این فایل به پایان رسیده است. برای افزایش سهمیه با پشتیبانی در تماس باشید.',
                    default => 'شما مجوز دانلود این فایل را ندارید.',
                },
            ], 403);
        }

        if ($file->isLocal() && $file->file_path) {
            abort_if(str_contains($file->file_path, '..'), 404, 'مسیر فایل نامعتبر است.');
            abort_unless(Storage::disk('local')->exists($file->file_path), 404, 'فایل روی سرور یافت نشد.');

            return Storage::disk('local')->download(
                $file->file_path,
                $file->original_name ?: basename($file->file_path),
                [
                    'X-Content-Type-Options' => 'nosniff',
                    'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
                ]
            );
        }

        if ($file->external_url) {
            abort_unless((bool) preg_match('#^https?://#i', $file->external_url), 400, 'آدرس لینک خارجی نامعتبر است.');

            return redirect()->away($file->external_url);
        }

        abort(404, 'منبع فایل یافت نشد.');
    }
}
