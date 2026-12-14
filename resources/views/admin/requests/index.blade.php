@extends('layouts.panel')

@section('title', 'درخواست‌های دسترسی')
@section('panel_title', 'درخواست‌های دسترسی')

@section('content')
    <div class="card mb-6 p-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.requests.index', ['status' => 'all']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'all' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                همه ({{ fa($counts['all']) }})
            </a>
            <a href="{{ route('admin.requests.index', ['status' => 'pending']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'pending' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                در انتظار ({{ fa($counts['pending']) }})
            </a>
            <a href="{{ route('admin.requests.index', ['status' => 'approved']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'approved' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                تأیید شده ({{ fa($counts['approved']) }})
            </a>
            <a href="{{ route('admin.requests.index', ['status' => 'rejected']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'rejected' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                رد شده ({{ fa($counts['rejected']) }})
            </a>
        </div>
    </div>

    <div class="card overflow-hidden">
        @if($requests->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">درخواستی یافت نشد.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">کاربر</th>
                            <th class="table-th">دوره</th>
                            <th class="table-th">پیگیری واریز</th>
                            <th class="table-th">رسید</th>
                            <th class="table-th">توضیح کاربر</th>
                            <th class="table-th">تاریخ</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $r)
                            <tr class="table-row-hover">
                                <td class="table-td">
                                    <a href="{{ route('admin.users.show', $r->user) }}" class="text-sm font-semibold text-primary-600 hover:underline dark:text-primary-300">{{ $r->user->displayName() }}</a>
                                    <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ pretty_mobile($r->user->mobile) }}</div>
                                </td>
                                <td class="table-td text-sm">{{ $r->course->title }}</td>
                                <td class="table-td text-xs" dir="ltr">{{ $r->tracking_code ?: '—' }}</td>
                                <td class="table-td">
                                    @if($r->receipt_path)
                                        <a href="{{ route('admin.requests.receipt', $r) }}" target="_blank" rel="noopener" title="مشاهده تصویر رسید">
                                            <img src="{{ route('admin.requests.receipt', $r) }}" alt="رسید واریز" class="h-14 w-20 rounded-lg border border-slate-200 object-fill transition hover:opacity-80 dark:border-white/10">
                                        </a>
                                    @else
                                        <span class="text-xs text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="table-td max-w-48 text-xs text-slate-500 dark:text-slate-400">{{ $r->user_note ?: '—' }}</td>
                                <td class="table-td text-xs">{{ fa_date($r->created_at) }}</td>
                                <td class="table-td">
                                    @if($r->status->value === 'pending')
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار'])
                                    @elseif($r->status->value === 'approved')
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'تأیید شد'])
                                    @else
                                        @include('components.badge', ['color' => 'rose', 'slot' => 'رد شد'])
                                    @endif
                                </td>
                                <td class="table-td">
                                    @if($r->status->value === 'pending')
                                        <div class="flex flex-wrap gap-2">
                                            <button data-modal-open="approve-{{ $r->id }}" class="btn-primary !px-3 !py-1.5 text-xs">تأیید و صدور مجوز</button>
                                            <button data-modal-open="reject-{{ $r->id }}" class="btn-danger">رد</button>
                                        </div>
                                    @else
                                        <div class="text-xs text-slate-400">
                                            {{ $r->admin_note ?: '—' }}
                                            @if($r->handled_at)
                                                <div class="mt-1">{{ fa_datetime($r->handled_at) }}</div>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 pb-5">
                @include('partials.pager', ['paginator' => $requests])
            </div>
        @endif
    </div>

    @if($requests->isNotEmpty())
        @foreach($requests->where('status.value', 'pending') as $r)
            <!-- مودال تأیید -->
            <div id="approve-{{ $r->id }}" data-modal-panel class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
                <div class="card relative w-full max-w-md p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="font-bold">تأیید درخواست و صدور مجوز</h3>
                        <button data-modal-close class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-500/10 hover:text-rose-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <div class="mb-4 rounded-xl bg-primary-500/10 p-3 text-xs leading-6">
                        کاربر <span class="font-bold">{{ $r->user->displayName() }}</span> برای دوره <span class="font-bold">{{ $r->course->title }}</span>
                        @if($r->tracking_code) — پیگیری واریز: <span dir="ltr" class="font-bold">{{ fa($r->tracking_code) }}</span>@endif
                    </div>
                    @if($r->receipt_path)
                        <a href="{{ route('admin.requests.receipt', $r) }}" target="_blank" rel="noopener" class="mb-3 block">
                            <img src="{{ route('admin.requests.receipt', $r) }}" alt="رسید واریز" class="max-h-56 rounded-xl border border-slate-200 object-contain dark:border-white/10">
                        </a>
                        <p class="mb-3 text-center text-[11px] text-slate-400">برای بزرگ‌نمایی روی رسید کلیک کنید</p>
                    @endif
                    <form method="POST" action="{{ route('admin.requests.approve', $r) }}">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="label-base">مدت اعتبار (روز)</label>
                                <input type="number" name="days" min="0" max="3650" class="input-base" value="{{ $settings->default_permission_days ?: '' }}">
                                <p class="mt-1 text-xs text-slate-400">صفر یا خالی = بدون انقضا</p>
                            </div>
                            <div>
                                <label class="label-base">سقف دانلود</label>
                                <input type="number" name="max_downloads" min="0" max="9999" class="input-base" value="{{ $settings->default_max_downloads ?: '' }}">
                                <p class="mt-1 text-xs text-slate-400">صفر یا خالی = نامحدود</p>
                            </div>
                            <div class="col-span-2">
                                <label class="label-base">یادداشت</label>
                                <input type="text" name="admin_note" class="input-base" placeholder="مثلاً واریز بررسی و تأیید شد">
                            </div>
                            <label class="col-span-2 flex items-center gap-2 text-sm">
                                <input type="checkbox" name="notify_sms" value="1" class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-400">
                                <span class="text-slate-600 dark:text-slate-300">پیامک اطلاع‌رسانی به کاربر</span>
                            </label>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="btn-primary flex-1">تأیید و صدور مجوز</button>
                            <button type="button" data-modal-close class="btn-ghost">انصراف</button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- مودال رد -->
            <div id="reject-{{ $r->id }}" data-modal-panel class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
                <div class="card relative w-full max-w-md p-6">
                    <div class="mb-4 flex items-center justify-between">
                        <h3 class="font-bold">رد درخواست</h3>
                        <button data-modal-close class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-500/10 hover:text-rose-500">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('admin.requests.reject', $r) }}">
                        @csrf
                        <div>
                            <label class="label-base">دلیل رد (برای نمایش به کاربر)</label>
                            <textarea name="admin_note" rows="3" class="input-base" placeholder="مثلاً واریزی با مشخصات اعلامی مطابقت ندارد"></textarea>
                        </div>
                        <div class="mt-4 flex gap-2">
                            <button type="submit" class="btn-danger flex-1">رد درخواست</button>
                            <button type="button" data-modal-close class="btn-ghost">انصراف</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
