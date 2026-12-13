@extends('layouts.panel')

@section('title', 'مجوزهای دانلود')
@section('panel_title', 'مجوزهای دانلود')

@section('content')
    <!-- صدور مجوز مستقیم -->
    <div class="card mb-6 p-6">
        <h3 class="mb-5 font-bold">صدور مجوز برای کاربر</h3>
        <form method="POST" action="{{ route('admin.permissions.store') }}">
            @csrf
            <div class="grid gap-4 md:grid-cols-5">
                <div>
                    <label class="label-base">شماره موبایل *</label>
                    <input type="text" name="mobile" required dir="ltr" class="input-base" placeholder="09xxxxxxxxx" value="{{ old('mobile') }}">
                    @error('mobile')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label-base">دوره *</label>
                    <select name="course_id" required class="input-base">
                        <option value="">انتخاب...</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}">{{ $course->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label-base">مدت (روز)</label>
                    <input type="number" name="days" min="0" max="3650" class="input-base" value="{{ $settings->default_permission_days ?: '' }}" placeholder="۰ = بی‌انقضا">
                </div>
                <div>
                    <label class="label-base">سقف دانلود</label>
                    <input type="number" name="max_downloads" min="0" max="9999" class="input-base" value="{{ $settings->default_max_downloads ?: '' }}" placeholder="۰ = نامحدود">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="btn-primary w-full">صدور مجوز</button>
                </div>
            </div>
        </form>
    </div>

    <!-- فیلترها -->
    <div class="card mb-6 p-4">
        <form method="GET" class="flex flex-wrap items-center gap-3">
            <select name="status" class="input-base max-w-40">
                <option value="" {{ !$status ? 'selected' : '' }}>همه وضعیت‌ها</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>فعال</option>
                <option value="revoked" {{ $status === 'revoked' ? 'selected' : '' }}>لغو شده</option>
            </select>
            <input type="text" name="q" value="{{ $q }}" class="input-base max-w-sm" placeholder="جستجو: کاربر یا دوره...">
            <button type="submit" class="btn-ghost">فیلتر</button>
        </form>
    </div>

    <div class="card overflow-hidden">
        @if($permissions->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">مجوزی یافت نشد.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">کاربر</th>
                            <th class="table-th">دوره</th>
                            <th class="table-th">انقضا</th>
                            <th class="table-th">مصرف</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">تمدید</th>
                            <th class="table-th">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $p)
                            <tr class="table-row-hover">
                                <td class="table-td">
                                    <a href="{{ route('admin.users.show', $p->user) }}" class="text-sm font-semibold text-primary-600 hover:underline dark:text-primary-300">{{ $p->user->displayName() }}</a>
                                    <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ pretty_mobile($p->user->mobile) }}</div>
                                </td>
                                <td class="table-td text-sm">{{ $p->course->title }}</td>
                                <td class="table-td text-xs">
                                    {{ $p->expires_at ? jdate($p->expires_at) : 'بدون انقضا' }}
                                    @if($p->expires_at)<span class="text-slate-400">({{ fa(\App\Support\Persian::daysLeft($p->expires_at)) }} روز)</span>@endif
                                </td>
                                <td class="table-td text-xs">{{ fa($p->used_downloads) }}/{{ $p->max_downloads ? fa($p->max_downloads) : '∞' }}</td>
                                <td class="table-td">
                                    @if($p->status->value === 'revoked')
                                        @include('components.badge', ['color' => 'rose', 'slot' => 'لغو شده'])
                                    @elseif($p->isExpired())
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'منقضی'])
                                    @elseif($p->isExhausted())
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'سهمیه تمام'])
                                    @else
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'فعال'])
                                    @endif
                                </td>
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
                                            <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">ریست</button>
                                        </form>
                                        @if($p->status->value === 'active')
                                            <form method="POST" action="{{ route('admin.permissions.revoke', $p) }}" data-confirm="دسترسی لغو شود؟">
                                                @csrf
                                                <button type="submit" class="btn-danger">لغو</button>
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
            <div class="px-5 pb-5">
                @include('partials.pager', ['paginator' => $permissions])
            </div>
        @endif
    </div>
@endsection
