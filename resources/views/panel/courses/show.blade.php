@extends('layouts.panel')

@section('title', 'دانلود دوره: '.$course->title)
@section('panel_title', $course->title)

@section('content')
    <a href="{{ route('panel.courses.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-primary-500 dark:text-slate-400">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
        بازگشت به دوره‌های من
    </a>

    <!-- وضعیت دسترسی -->
    @if($permission && $permission->isUsable())
        <div class="card mb-6 p-6">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    @include('components.badge', ['color' => 'emerald', 'slot' => 'دسترسی فعال'])
                    <span class="text-sm text-slate-500 dark:text-slate-400">
                        انقضا: <span class="font-bold text-slate-700 dark:text-slate-200">{{ $permission->expires_at ? jdate($permission->expires_at) : 'ندارد' }}</span>
                        @if($permission->expires_at)
                            <span class="text-xs">({{ fa(\App\Support\Persian::daysLeft($permission->expires_at)) }} روز باقی‌مانده)</span>
                        @endif
                    </span>
                </div>
                <div class="text-xs text-slate-400">
                    هر کلیک روی «دریافت لینک» یک لینک امن با اعتبار {{ fa(config('services.downloads.link_ttl')) }} دقیقه می‌سازد.
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="text-xs text-slate-500 dark:text-slate-400">سهمیه دانلود:</span>
                @if($permission->max_downloads)
                    <div class="h-2 w-52 overflow-hidden rounded-full bg-slate-200 dark:bg-white/10">
                        <div class="h-full rounded-full bg-gradient-to-l from-primary-500 to-accent-400" style="width: {{ min(100, round($permission->used_downloads / max(1, $permission->max_downloads) * 100)) }}%"></div>
                    </div>
                    <span class="text-xs font-semibold">{{ fa($permission->used_downloads) }} از {{ fa($permission->max_downloads) }}</span>
                @else
                    <span class="text-xs font-semibold text-emerald-600 dark:text-emerald-400">نامحدود (تاکنون {{ fa($permission->used_downloads) }} دانلود)</span>
                @endif
            </div>
        </div>
    @elseif($permission && $permission->status->value === 'revoked')
        <div class="card mb-6 p-6 text-sm text-rose-500">دسترسی این دوره برای شما لغو شده است. برای اطلاعات بیشتر تیکت پشتیبانی ثبت کنید.</div>
    @elseif($permission && $permission->isExpired())
        <div class="card mb-6 p-6 text-sm text-amber-600 dark:text-amber-300">
            دسترسی شما به این دوره در تاریخ <span class="font-bold">{{ jdate($permission->expires_at) }}</span> منقضی شده است. برای تمدید، تیکت پشتیبانی ثبت کنید.
        </div>
    @elseif($permission && $permission->isExhausted())
        <div class="card mb-6 p-6 text-sm text-amber-600 dark:text-amber-300">سهمیه دانلود شما برای این دوره به پایان رسیده است. برای افزایش سهمیه، تیکت پشتیبانی ثبت کنید.</div>
    @elseif($request && $request->status->value === 'pending')
        <div class="card mb-6 p-6 text-sm text-amber-600 dark:text-amber-300">
            درخواست فعال‌سازی شما در تاریخ {{ jdate($request->created_at) }} ثبت شده و در انتظار بررسی ادمین است.
            @if($request->tracking_code)
                <span class="block mt-1 text-xs">شماره پیگیری واریز: {{ fa($request->tracking_code) }}</span>
            @endif
        </div>
    @elseif($request && $request->status->value === 'rejected')
        <div class="card mb-6 p-6 text-sm text-rose-500">
            درخواست شما برای این دوره رد شده است.
            @if($request->admin_note)<span class="block mt-1 text-xs text-slate-500 dark:text-slate-400">دلیل: {{ $request->admin_note }}</span>@endif
            @include('panel.partials.request-form')
        </div>
    @else
        <div class="card mb-6 p-6">
            <div class="mb-3 text-sm font-bold">شما به این دوره دسترسی ندارید</div>
            <p class="mb-4 text-sm leading-7 text-slate-500 dark:text-slate-400">پس از واریز مبلغ دوره به‌صورت کارت به کارت، درخواست فعال‌سازی ثبت کنید تا ادمین دسترسی دانلود را برای شما فعال کند.</p>
            @include('panel.partials.request-form')
        </div>
    @endif

    <!-- فایل‌ها -->
    <div class="card overflow-hidden">
        <div class="p-5">
            <h3 class="font-bold">فایل‌های دوره ({{ fa($course->files_count) }})</h3>
        </div>
        @if($course->files->isEmpty())
            <div class="border-t border-slate-100 p-8 text-center text-sm text-slate-400 dark:border-white/5">فایلی برای این دوره ثبت نشده است.</div>
        @else
            <ul class="divide-y divide-slate-100 dark:divide-white/5">
                @foreach($course->files as $file)
                    <li class="flex flex-wrap items-center gap-3 px-5 py-4">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $file->type->value === 'video' ? 'bg-accent-500/10 text-accent-500 dark:text-accent-300' : ($file->type->value === 'source' ? 'bg-primary-500/10 text-primary-500 dark:text-primary-300' : 'bg-slate-500/10 text-slate-500 dark:text-slate-300') }}">
                            @if($file->type->value === 'video')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.6V8.4L15.5 12 12 15.6Z"/></svg>
                            @elseif($file->type->value === 'source')
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-4 3 4 3m8-6 4 3-4 3m-3-10l-2 14"/></svg>
                            @else
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/></svg>
                            @endif
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-semibold">{{ $file->title }}</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs text-slate-400">
                                <span>{{ $file->type->label() }}</span>
                                <span>•</span>
                                <span>{{ $file->source->label() }}</span>
                                @if($file->size_bytes)<span>•</span><span>{{ human_size($file->size_bytes) }}</span>@endif
                                @if($file->downloads_count > 0)<span>•</span><span>{{ fa($file->downloads_count) }} دانلود</span>@endif
                            </div>
                        </div>

                        @if($permission && $permission->isUsable())
                            <button data-file-link="{{ route('panel.files.link', $file) }}"
                                    class="btn-primary !px-4 !py-2 text-xs">
                                دریافت لینک دانلود
                            </button>
                        @else
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-500/10 text-slate-400" title="نیازمند دسترسی">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-7-9h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm3 1V5a4 4 0 1 1 8 0v2"/></svg>
                            </span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
