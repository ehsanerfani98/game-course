<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Services\DownloadService;
use App\Services\Sms\IppanelService;
use App\Support\Persian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly DownloadService $downloads,
        private readonly IppanelService $sms,
    ) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $users = User::withCount('permissions')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('mobile', 'like', "%{$q}%")
                        ->orWhere('name', 'like', "%{$q}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function show(User $user): View
    {
        $user->loadCount(['permissions', 'tickets', 'accessRequests']);

        $permissions = $user->permissions()->with('course')->latest()->get();

        $requests = $user->accessRequests()->with('course')->latest()->get();

        $courses = Course::orderBy('title')->get();

        return view('admin.users.show', compact('user', 'permissions', 'requests', 'courses'));
    }

    /** ویرایش اطلاعات کاربر در پنل مدیریت */
    public function update(Request $request, User $user): RedirectResponse
    {
        // نرمال‌سازی شماره موبایل پیش از بررسی یکتایی تا شماره‌های معادل تکراری نشوند
        if ($request->filled('mobile')) {
            $request->merge(['mobile' => Persian::normalizeMobile((string) $request->input('mobile'))]);
        }

        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:191', 'unique:users,email,'.$user->id],
            'mobile' => ['required', 'string', 'max:15', 'unique:users,mobile,'.$user->id],
            'role' => ['required', 'in:'.implode(',', array_column(UserRole::cases(), 'value'))],
        ], [
            'mobile.required' => 'شماره موبایل الزامی است.',
            'mobile.unique' => 'این شماره موبایل قبلاً برای کاربر دیگری ثبت شده است.',
            'email.unique' => 'این ایمیل قبلاً برای کاربر دیگری ثبت شده است.',
            'email.email' => 'ایمیل واردشده معتبر نیست.',
        ]);

        if (! Persian::isValidMobile($data['mobile'])) {
            return back()->withErrors(['mobile' => 'شماره موبایل معتبر نیست. فرمت صحیح: 09xxxxxxxxx'])->withInput();
        }

        // جلوگیری از حذف دسترسی مدیریت از حساب خود ادمین
        if ($user->id === $request->user()->id && $data['role'] !== UserRole::Admin->value) {
            return back()->withErrors(['role' => 'امکان کاهش نقش حساب مدیریت خودتان وجود ندارد.'])->withInput();
        }

        $data['name'] = $data['name'] ?? null;
        $data['email'] = $data['email'] ?? null;

        $user->update($data);

        return back()->with('status', 'اطلاعات کاربر با موفقیت به‌روزرسانی شد.');
    }

    /** صدور مجوز دانلود برای یک کاربر مشخص */
    public function storePermission(Request $request, User $user): RedirectResponse
    {
        $data = $this->validatePermission($request);

        $course = Course::findOrFail($data['course_id']);

        $this->downloads->issue(
            $user,
            $course,
            $data['days'],
            $data['max_downloads'],
            $data['note'] ?: null,
            $request->user()
        );

        if ($request->boolean('notify_sms')) {
            $this->sms->notifyAccessGranted($user->mobile, $user->displayName(), $course->title);
        }

        return back()->with('status', "مجوز دانلود «{$course->title}» برای {$user->displayName()} صادر شد.");
    }

    protected function validatePermission(Request $request): array
    {
        return $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'days' => ['nullable', 'integer', 'min:0', 'max:3650'],
            'max_downloads' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
