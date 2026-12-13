<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\DownloadPermission;
use App\Models\User;
use App\Services\DownloadService;
use App\Support\Persian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PermissionController extends Controller
{
    public function __construct(private readonly DownloadService $downloads) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q = trim((string) $request->query('q', ''));

        $permissions = DownloadPermission::with(['user', 'course'])
            ->when(in_array($status, ['active', 'revoked']), fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->whereHas('user', fn ($u) => $u->where('mobile', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%"))
                        ->orWhereHas('course', fn ($c) => $c->where('title', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $courses = Course::orderBy('title')->get();

        return view('admin.permissions.index', compact('permissions', 'status', 'q', 'courses'));
    }

    /** صدور مجوز مستقیم با شماره موبایل */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
            'course_id' => ['required', 'exists:courses,id'],
            'days' => ['nullable', 'integer', 'min:0', 'max:3650'],
            'max_downloads' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $mobile = Persian::normalizeMobile($data['mobile']);
        $user = User::where('mobile', $mobile)->first();

        if (! $user) {
            return back()->withErrors(['mobile' => 'کاربری با این شماره موبایل یافت نشد.'])->withInput();
        }

        $course = Course::findOrFail($data['course_id']);

        $this->downloads->issue($user, $course, $data['days'], $data['max_downloads'], $data['note'] ?: null, $request->user());

        return back()->with('status', "مجوز «{$course->title}» برای {$user->displayName()} صادر شد.");
    }

    /** تمدید تاریخ انقضا */
    public function extend(Request $request, DownloadPermission $permission): RedirectResponse
    {
        $data = $request->validate([
            'days' => ['required', 'integer', 'min:1', 'max:3650'],
        ], [
            'days.required' => 'تعداد روز تمدید الزامی است.',
        ]);

        $this->downloads->extend($permission, $data['days'], $request->user());

        return back()->with('status', 'تاریخ انقضا تمدید شد.');
    }

    /** صفر کردن شمارنده دانلود (کل مجوز و به‌تفکیک هر فایل) */
    public function reset(DownloadPermission $permission): RedirectResponse
    {
        $permission->fileUsages()->delete();
        $permission->update(['used_downloads' => 0]);

        return back()->with('status', 'شمارنده دانلود صفر شد.');
    }

    /** لغو دسترسی */
    public function revoke(DownloadPermission $permission): RedirectResponse
    {
        $permission->update(['status' => 'revoked']);

        return back()->with('status', 'دسترسی لغو شد.');
    }

    /** فعال‌سازی مجدد */
    public function activate(DownloadPermission $permission): RedirectResponse
    {
        $permission->update(['status' => 'active']);

        return back()->with('status', 'دسترسی فعال شد.');
    }
}
