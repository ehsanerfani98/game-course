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
            <div class="mb-2 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    @include('components.badge', ['color' => 'emerald', 'slot' => 'دسترسی فعال'])
                    <span class="text-sm text-slate-500 dark:text-slate-400">
                        انقضا: <span class="font-bold text-slate-700 dark:text-slate-200">{{ $permission->expires_at ? fa_date($permission->expires_at) : 'ندارد' }}</span>
                        @if($permission->expires_at)
                            <span class="text-xs">({{ fa(\App\Support\Persian::daysLeft($permission->expires_at)) }} روز باقی‌مانده)</span>
                        @endif
                    </span>
                </div>
                <div class="text-xs text-slate-400">
                    هر کلیک روی «دریافت لینک» یک لینک امن با اعتبار {{ fa($ttl) }} دقیقه می‌سازد.
                </div>
            </div>
            <p class="text-xs leading-6 text-slate-400">سهمیه دانلود برای هر فایل (هر لینک دانلود) جداگانه محاسبه می‌شود؛ دانلود یک فایل از سهمیه بقیه فایل‌ها کم نمی‌کند.</p>
        </div>
    @elseif($permission && $permission->status->value === 'revoked')
        <div class="card mb-6 p-6 text-sm text-rose-500">دسترسی این دوره برای شما لغو شده است. برای اطلاعات بیشتر تیکت پشتیبانی ثبت کنید.</div>
    @elseif($permission && $permission->isExpired())
        <div class="card mb-6 p-6 text-sm text-amber-600 dark:text-amber-300">
            دسترسی شما به این دوره در تاریخ <span class="font-bold">{{ fa_date($permission->expires_at) }}</span> منقضی شده است. برای تمدید، تیکت پشتیبانی ثبت کنید.
        </div>
    @elseif($request && $request->status->value === 'pending')
        <div class="card mb-6 p-6 text-sm text-amber-600 dark:text-amber-300">
            درخواست فعال‌سازی شما در تاریخ {{ fa_date($request->created_at) }} ثبت شده و در انتظار بررسی ادمین است.
            @if($request->tracking_code)
                <span class="block mt-1 text-xs">شماره پیگیری واریز: {{ fa($request->tracking_code) }}</span>
            @endif
            @if($request->receipt_path)
                <span class="block mt-1 text-xs">تصویر رسید: ثبت شده ✓</span>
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
            @php($withoutChapter = $course->files->whereNull('chapter_id'))
            @foreach($course->chapters as $chapter)
                @php($chapterFiles = $course->files->where('chapter_id', $chapter->id))
                @if($chapterFiles->isNotEmpty())
                    <div class="border-t border-slate-100 px-5 py-2.5 text-xs font-bold text-slate-500 dark:border-white/5 dark:text-slate-400">
                        {{ $chapter->title }}
                    </div>
                    <ul class="divide-y divide-slate-100 dark:divide-white/5">
                        @foreach($chapterFiles as $file)
                            @include('partials.panel-course-file-row', ['file' => $file])
                        @endforeach
                    </ul>
                @endif
            @endforeach
            @if($withoutChapter->isNotEmpty())
                @if($course->chapters->isNotEmpty())
                    <div class="border-t border-slate-100 px-5 py-2.5 text-xs font-bold text-slate-500 dark:border-white/5 dark:text-slate-400">سایر فایل‌ها</div>
                @endif
                <ul class="divide-y divide-slate-100 dark:divide-white/5">
                    @foreach($withoutChapter as $file)
                        @include('partials.panel-course-file-row', ['file' => $file])
                    @endforeach
                </ul>
            @endif
        @endif
    </div>
@endsection
