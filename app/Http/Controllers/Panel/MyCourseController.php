<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use App\Models\Course;
use App\Models\CourseFile;
use App\Models\DownloadPermission;
use App\Services\DownloadService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MyCourseController extends Controller
{
    public function __construct(private readonly DownloadService $downloads) {}

    /** دوره‌های من */
    public function index(): View
    {
        $user = auth()->user();

        $permissions = $user->permissions()->with(['course.files'])->get();

        $requests = $user->accessRequests()->with('course')->latest()->take(10)->get();

        return view('panel.courses.index', compact('permissions', 'requests'));
    }

    /** صفحه یک دوره با لیست فایل‌ها */
    public function show(Course $course): View|RedirectResponse
    {
        $course->loadCount('files')->load('files');

        $permission = auth()->user()->permissions()->where('course_id', $course->id)->first();

        $request = auth()->user()->accessRequests()->where('course_id', $course->id)->latest()->first();

        return view('panel.courses.show', compact('course', 'permission', 'request'));
    }

    /** ثبت درخواست فعال‌سازی دوره (پرداخت کارت به کارت) */
    public function requestAccess(Request $request, Course $course): RedirectResponse
    {
        $user = auth()->user();

        if ($user->permissions()->where('course_id', $course->id)->exists()) {
            return back()->with('error', 'شما قبلاً به این دوره دسترسی دارید.');
        }

        $existsPending = $user->accessRequests()
            ->where('course_id', $course->id)
            ->where('status', 'pending')
            ->exists();

        if ($existsPending) {
            return back()->with('error', 'درخواست قبلی شما برای این دوره در انتظار بررسی است.');
        }

        $data = $request->validate([
            'tracking_code' => ['nullable', 'string', 'max:100'],
            'user_note' => ['nullable', 'string', 'max:1000'],
        ], [
            'tracking_code.max' => 'شماره پیگیری حداکثر ۱۰۰ کاراکتر است.',
        ]);

        AccessRequest::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'tracking_code' => $data['tracking_code'] ?? null,
            'user_note' => $data['user_note'] ?? null,
        ]);

        return redirect()
            ->route('panel.courses.index')
            ->with('status', 'درخواست شما ثبت شد. پس از بررسی و تأیید واریز، دسترسی فعال می‌شود.');
    }

    /** دریافت لینک دانلود موقت برای یک فایل */
    public function fileLink(Request $request, CourseFile $file): JsonResponse
    {
        $permission = auth()->user()
            ->permissions()
            ->where('course_id', $file->course_id)
            ->first();

        if (! $permission || ! $permission->isUsable()) {
            return response()->json([
                'message' => 'دسترسی دانلود برای این دوره فعال نیست.',
            ], 403);
        }

        $ttl = max(1, (int) config('services.downloads.link_ttl', 15));

        return response()->json([
            'url' => $this->downloads->signedUrl($file),
            'expires_in_minutes' => $ttl,
        ]);
    }
}
