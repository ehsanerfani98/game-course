@extends('layouts.panel')

@section('title', 'کاربر: '.$user->displayName())
@section('panel_title', 'کاربر: '.$user->displayName())

@section('content')
    <a href="{{ route('admin.users.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-primary-500 dark:text-slate-400">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
        بازگشت به کاربران
    </a>

    <div class="grid gap-6 lg:grid-cols-3">
        <!-- اطلاعات کاربر -->
        <div class="card p-6">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="font-bold">اطلاعات کاربر</h3>
                @if($user->isAdmin())
                    @include('components.badge', ['color' => 'violet', 'slot' => 'مدیر'])
                @endif
            </div>
            <div class="mb-5 space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">عضویت</span><span class="font-semibold">{{ fa_date($user->created_at) }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">آخرین ورود</span><span class="font-semibold">{{ $user->last_login_at ? fa_datetime($user->last_login_at) : '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500 dark:text-slate-400">تیکت‌ها</span><a href="{{ route('admin.tickets.index') }}" class="font-semibold text-primary-500 hover:underline">{{ fa($user->tickets_count) }}</a></div>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-3 border-t border-slate-100 pt-4 dark:border-white/5">
                @csrf
                @method('PUT')
                <h4 class="text-xs font-bold text-slate-500 dark:text-slate-400">ویرایش اطلاعات کاربر</h4>
                <div>
                    <label class="label-base">نام</label>
                    <input type="text" name="name" maxlength="100" class="input-base" value="{{ old('name', $user->name) }}">
                </div>
                <div>
                    <label class="label-base">موبایل *</label>
                    <input type="text" name="mobile" required dir="ltr" maxlength="15" class="input-base" value="{{ old('mobile', $user->mobile) }}">
                    @error('mobile')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                    <p class="mt-1 text-xs text-slate-400">با تغییر موبایل، کاربر با شماره جدید وارد می‌شود.</p>
                </div>
                <div>
                    <label class="label-base">ایمیل</label>
                    <input type="email" name="email" dir="ltr" class="input-base" value="{{ old('email', $user->email) }}">
                    @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label-base">نقش *</label>
                    <select name="role" class="input-base">
                        @foreach(\App\Enums\UserRole::cases() as $role)
                            <option value="{{ $role->value }}" {{ old('role', $user->role->value) === $role->value ? 'selected' : '' }}>{{ $role->value === 'admin' ? 'مدیر' : 'کاربر' }}</option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-slate-400">دقت کنید: کاربر با نقش مدیر به همه بخش‌های پنل مدیریت دسترسی دارد.</p>
                </div>
                <div class="pt-1">
                    <button type="submit" class="btn-primary w-full">ذخیره تغییرات</button>
                </div>
            </form>
        </div>

        <!-- صدور مجوز جدید -->
        <div class="card p-6 lg:col-span-2">
            <h3 class="mb-5 font-bold">صدور مجوز دانلود جدید</h3>
            <form method="POST" action="{{ route('admin.users.permissions.store', $user) }}">
                @csrf
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label-base">دوره</label>
                        <select name="course_id" required class="input-base">
                            <option value="">انتخاب دوره...</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-base">مدت اعتبار (روز)</label>
                        <input type="number" name="days" min="0" max="3650" class="input-base" value="{{ $settings->default_permission_days ?: '' }}" placeholder="۰ = بدون انقضا">
                        <p class="mt-1 text-xs text-slate-400">پیش‌فرض: {{ fa($settings->default_permission_days) }} روز — خالی یا صفر = بدون انقضا</p>
                    </div>
                    <div>
                        <label class="label-base">سقف تعداد دانلود</label>
                        <input type="number" name="max_downloads" min="0" max="9999" class="input-base" value="{{ $settings->default_max_downloads ?: '' }}" placeholder="۰ = نامحدود">
                        <p class="mt-1 text-xs text-slate-400">پیش‌فرض: {{ fa($settings->default_max_downloads) }} — خالی یا صفر = نامحدود</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label-base">یادداشت</label>
                        <input type="text" name="note" class="input-base" placeholder="مثلاً کد سفارش، دلیل صدور...">
                    </div>
                    <label class="flex items-center gap-2 text-sm sm:col-span-2">
                        <input type="checkbox" name="notify_sms" value="1" class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-400">
                        <span class="text-slate-600 dark:text-slate-300">ارسال پیامک اطلاع‌رسانی به کاربر (نیازمند تعریف الگو در ippanel)</span>
                    </label>
                </div>
                <div class="mt-5">
                    <button type="submit" class="btn-primary">صدور مجوز</button>
                </div>
            </form>
        </div>
    </div>

    <!-- مجوزهای کاربر -->
    <div class="card mt-6 overflow-hidden">
        <div class="p-5">
            <h3 class="font-bold">مجوزهای دانلود ({{ fa($permissions->count()) }})</h3>
        </div>
        @if($permissions->isEmpty())
            <div class="border-t border-slate-100 p-6 text-center text-sm text-slate-400 dark:border-white/5">این کاربر مجوزی ندارد.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">دوره</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">انقضا</th>
                            <th class="table-th">مصرف</th>
                            <th class="table-th">تمدید</th>
                            <th class="table-th">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $p)
                            <tr class="table-row-hover">
                                <td class="table-td font-semibold">{{ $p->course->title }}</td>
                                <td class="table-td">
                                    @if($p->status->value === 'revoked')
                                        @include('components.badge', ['color' => 'rose', 'slot' => 'لغو شده'])
                                    @elseif($p->isExpired())
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'منقضی'])
                                    @else
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'فعال'])
                                    @endif
                                </td>
                                <td class="table-td text-xs">
                                    {{ $p->expires_at ? fa_date($p->expires_at) : 'بدون انقضا' }}
                                    @if($p->expires_at)<span class="text-slate-400">({{ fa(\App\Support\Persian::daysLeft($p->expires_at)) }} روز)</span>@endif
                                </td>
                                <td class="table-td text-xs">{{ fa($p->used_downloads) }}/{{ $p->max_downloads ? fa($p->max_downloads) : '∞' }}</td>
                                <td class="table-td">
                                    <form method="POST" action="{{ route('admin.permissions.extend', $p) }}" class="flex items-center gap-2">
                                        @csrf
                                        <input type="number" name="days" value="30" min="1" max="3650" class="input-base !w-20 !px-2 !py-1.5 text-xs">
                                        <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">تمدید</button>
                                    </form>
                                </td>
                                <td class="table-td">
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('admin.permissions.reset', $p) }}" data-confirm="شمارنده دانلود صفر شود؟">
                                            @csrf
                                            <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">ریست شمارنده</button>
                                        </form>
                                        @if($p->status->value === 'active')
                                            <form method="POST" action="{{ route('admin.permissions.revoke', $p) }}" data-confirm="دسترسی لغو شود؟">
                                                @csrf
                                                <button type="submit" class="btn-danger">لغو دسترسی</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('admin.permissions.activate', $p) }}">
                                                @csrf
                                                <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">فعال‌سازی</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- درخواست‌های کاربر -->
    <div class="card mt-6 overflow-hidden">
        <div class="p-5">
            <h3 class="font-bold">درخواست‌های دسترسی ({{ fa($requests->count()) }})</h3>
        </div>
        @if($requests->isEmpty())
            <div class="border-t border-slate-100 p-6 text-center text-sm text-slate-400 dark:border-white/5">درخواستی ثبت نشده است.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">دوره</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">پیگیری</th>
                            <th class="table-th">تاریخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $r)
                            <tr class="table-row-hover">
                                <td class="table-td text-sm font-semibold">{{ $r->course->title }}</td>
                                <td class="table-td">
                                    @if($r->status->value === 'pending')
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار'])
                                    @elseif($r->status->value === 'approved')
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'تأیید شد'])
                                    @else
                                        @include('components.badge', ['color' => 'rose', 'slot' => 'رد شد'])
                                    @endif
                                </td>
                                <td class="table-td text-xs" dir="ltr">{{ $r->tracking_code ?: '—' }}</td>
                                <td class="table-td text-xs">{{ fa_date($r->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
