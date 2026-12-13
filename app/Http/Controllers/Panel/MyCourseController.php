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
use Illuminate\Support\Facades\Storage;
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
        $course->loadCount('files')->load(['files', 'chapters']);

        $permission = auth()->user()->permissions()->where('course_id', $course->id)->first();

        if ($permission) {
            $permission->load('fileUsages');
        }

        $request = auth()->user()->accessRequests()->where('course_id', $course->id)->latest()->first();

        $ttl = $this->downloads->linkTtlMinutes();

        return view('panel.courses.show', compact('course', 'permission', 'request', 'ttl'));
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
            // رسید واریز باید عکس باشد (PNG یا JPG)
            'receipt' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ], [
            'tracking_code.max' => 'شماره پیگیری حداکثر ۱۰۰ کاراکتر است.',
            'receipt.image' => 'فایل رسید باید تصویر باشد.',
            'receipt.mimes' => 'تصویر رسید فقط می‌تواند JPG یا PNG باشد.',
            'receipt.max' => 'حجم تصویر رسید حداکثر ۴ مگابایت است.',
        ]);

        $receiptPath = null;

        if ($request->hasFile('receipt')) {
            // رسید در مسیر خصوصی ذخیره می‌شود و فقط برای ادمین قابل مشاهده است
            $receiptPath = $request->file('receipt')->store('receipts', 'local');
        }

        AccessRequest::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'tracking_code' => $data['tracking_code'] ?? null,
            'user_note' => $data['user_note'] ?? null,
            'receipt_path' => $receiptPath,
        ]);

        return redirect()
            ->route('panel.courses.index')
            ->with('status', 'درخواست شما ثبت شد. پس از بررسی و تأیید واریز، دسترسی فعال می‌شود.');
    }

    /** دریافت لینک دانلود موقت برای یک فایل (اعتبار لینک از تنظیمات سایت) */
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

        if (! $permission->hasQuotaFor($file)) {
            return response()->json([
                'message' => 'سهمیه دانلود این فایل به پایان رسیده است.',
            ], 403);
        }

        $ttl = $this->downloads->linkTtlMinutes();

        return response()->json([
            'url' => $this->downloads->signedUrl($file),
            'expires_in_minutes' => $ttl,
        ]);
    }
}
