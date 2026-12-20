@extends('layouts.public')

@section('title', 'درباره ما')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-white/5">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute -top-16 left-1/3 h-56 w-56 rounded-full bg-accent-500/20 blur-3xl"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-14 text-center">
            <h1 class="text-3xl font-bold md:text-4xl">{!! highlighted($settings->about_title, 'درباره {'.$settings->site_name.'}') !!}</h1>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-500 dark:text-slate-400">{{ $settings->site_tagline }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-4xl px-4 py-10">
        <div class="card p-8">
            @if($settings->about_text && str_contains($settings->about_text, '<'))
                {{-- خروجی ادیتور متن --}}
                <div class="rich-text">{!! \App\Support\HtmlSanitizer::clean($settings->about_text) !!}</div>
            @else
                <div class="whitespace-pre-line text-sm leading-8 text-slate-600 dark:text-slate-300">
                    {{ $settings->about_text ?: 'ما یک آکادمی آنلاین آموزش بازی‌سازی هستیم؛ مسیری که از صفر تا ساخت بازی واقعی را با دوره‌های پروژه‌محور، فایل‌های کامل و پشتیبانی واقعی طی می‌کنیم. هدف ما این است که هر کاربر بعد از دوره، توانایی ساخت بازی مستقل را داشته باشد.' }}
                </div>
            @endif
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-3">
            <div class="card p-6 text-center">
                <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-primary-500/10 text-primary-500 dark:text-primary-300">
                    <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a2 2 0 0 1 2 2v13.5a1.5 1.5 0 0 1-1.5 1.5H6.5A2.5 2.5 0 0 1 4 17.5v-12Zm3 0h9v4H7v-4Z"/></svg>
                </span>
                <h3 class="mb-2 font-bold">آموزش پروژه‌محور</h3>
                <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">هر دوره با ساخت یک بازی واقعی همراه است؛ سورس‌کدها و فایل‌های پروژه کامل ارائه می‌شود.</p>
            </div>
            <div class="card p-6 text-center">
                <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-accent-500/10 text-accent-500 dark:text-accent-300">
                    <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/></svg>
                </span>
                <h3 class="mb-2 font-bold">پشتیبانی واقعی</h3>
                <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">سوالات شما را از طریق تیکت داخل پنل کاربری پاسخ می‌دهیم؛ بدون اینکه گم شوید.</p>
            </div>
            <div class="card p-6 text-center">
                <span class="mx-auto mb-3 flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-500/10 text-emerald-500 dark:text-emerald-300">
                    <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5 12 6m0 0-4.5 4.5M12 6v12m7-2v3a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-3"/></svg>
                </span>
                <h3 class="mb-2 font-bold">دانلود امن</h3>
                <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">لینک‌های دانلود امضاشده و موقت هستند و سهمیه دانلود هر کاربر دقیقاً مدیریت می‌شود.</p>
            </div>
        </div>

        <div class="card mt-8 p-8">
            <h2 class="mb-4 text-lg font-bold">ارتباط با ما</h2>
            <div class="grid gap-4 text-sm text-slate-600 sm:grid-cols-2 dark:text-slate-300">
                @if($settings->contact_email)
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 dark:bg-white/5">
                        <span class="text-slate-400">ایمیل:</span>
                        <span dir="ltr" class="font-semibold">{{ $settings->contact_email }}</span>
                    </div>
                @endif
                @if($settings->contact_phone)
                    <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 dark:bg-white/5">
                        <span class="text-slate-400">تلفن:</span>
                        <span class="font-semibold">{{ fa($settings->contact_phone) }}</span>
                    </div>
                @endif
                <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-4 dark:bg-white/5">
                    <span class="text-slate-400">پشتیبانی:</span>
                    <span>از طریق تیکت داخل پنل کاربری</span>
                </div>
            </div>
        </div>
    </section>
@endsection
