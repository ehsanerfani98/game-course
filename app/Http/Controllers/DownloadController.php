<?php

namespace App\Http\Controllers;

use App\Models\CourseFile;
use App\Models\DownloadPermission;
use App\Services\DownloadService;
use Illuminate\Http\Request;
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
                    $permission && $permission->isExhausted() => 'سهمیه دانلود شما به پایان رسیده است. برای افزایش سهمیه با پشتیبانی در تماس باشید.',
                    default => 'شما مجوز دانلود این فایل را ندارید.',
                },
            ], 403);
        }

        if (! $this->downloads->consume($permission, $file, $request)) {
            // بین صدور لینک و کلیک، مجوز باطل/منقضی/تمام شده است
            $permission->refresh();

            return response()->view('errors.download-denied', [
                'reason' => match (true) {
                    $permission->status->value === 'revoked' => 'دسترسی این دوره برای شما لغو شده است.',
                    $permission->isExpired() => 'دسترسی شما به این دوره منقضی شده است. برای تمدید با پشتیبانی در تماس باشید.',
                    default => 'سهمیه دانلود شما به پایان رسیده است. برای افزایش سهمیه با پشتیبانی در تماس باشید.',
                },
            ], 403);
        }

        if ($file->isLocal() && $file->file_path) {
            abort_unless(\Illuminate\Support\Facades\Storage::disk('local')->exists($file->file_path), 404, 'فایل روی سرور یافت نشد.');

            return \Illuminate\Support\Facades\Storage::disk('local')->download(
                $file->file_path,
                $file->original_name ?: basename($file->file_path)
            );
        }

        if ($file->external_url) {
            return redirect()->away($file->external_url);
        }

        abort(404, 'منبع فایل یافت نشد.');
    }
}
