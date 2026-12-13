@extends('layouts.public')

@section('title', 'خانه')

@section('content')
    <!-- هیرو سبک سبزلرن -->
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 left-1/4 h-64 w-64 rounded-full bg-primary-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute top-32 -right-16 h-64 w-64 rounded-full bg-accent-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-4 pb-14 pt-14 md:pt-20">
            <div class="max-w-3xl">
                <h1 class="text-4xl font-extrabold leading-[1.4] text-slate-800 md:text-5xl md:leading-[1.35] dark:text-slate-100">
                    از صفر تا
                    <span class="highlight-box">ساخت بازی</span>
                    واقعی
                </h1>

                <p class="mt-5 max-w-2xl text-base leading-8 text-slate-500 md:text-lg md:leading-9 dark:text-slate-400">
                    {{ $settings->site_tagline }} — دوره‌های پروژه‌محور با فایل‌های کامل، سورس‌کدها و پشتیبانی واقعی؛ دسترسی پس از تأیید پرداخت، در چند دقیقه فعال می‌شود.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('courses.index') }}" class="btn-primary px-8 py-3 text-base">
                        مشاهده دوره‌ها
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                    </a>
                    <a href="{{ route('about') }}" class="btn-ghost px-8 py-3 text-base">درباره ما</a>
                </div>

                <!-- چیپ‌های آمار سبک سبزلرن -->
                <div class="mt-9 flex flex-wrap items-center gap-x-8 gap-y-3 text-sm font-medium text-slate-600 dark:text-slate-300">
                    <span class="inline-flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-500/10 text-primary-500">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.3 2.8 10.5 12 14.7l9.2-4.2L12 6.3Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M6.5 12.7v4.1c0 1.3 2.5 2.6 5.5 2.6s5.5-1.3 5.5-2.6v-4.1"/></svg>
                        </span>
                        {{ fa($stats['courses']) }}+ موضوع مختلف بازی‌سازی
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-accent-500/10 text-accent-500">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v12m0 0-4-4m4 4 4-4M4 20h16"/></svg>
                        </span>
                        {{ fa($stats['files']) }} فایل آموزشی و سورس
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-primary-500/10 text-primary-500">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0ZM5 20a7 7 0 0 1 14 0"/></svg>
                        </span>
                        {{ fa($stats['users']) }} کاربر عضو
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- ویژگی‌ها -->
    <section class="mx-auto max-w-6xl px-4 py-10">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold md:text-3xl"><span class="text-primary-500">چرا</span> {{ $settings->site_name }}؟</h2>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M20.3 13.9 19.7 10c-.3-2.2-2.1-3.9-4.3-3.9H8.6c-2.2 0-4 1.7-4.3 3.9l-.6 3.9c-.2 1.6 1 3.1 2.7 3.1 1.1 0 2.1-.6 2.6-1.6l.3-.6c.4-.8 1.2-1.3 2.1-1.3h1.2c.9 0 1.7.5 2.1 1.3l.3.6c.5 1 1.5 1.6 2.6 1.6 1.7 0 3-1.5 2.7-3.1Z"/>', 'title' => 'فایل‌های کامل دوره', 'text' => 'ویدیوها، سورس‌کدها و فایل‌های پروژه به‌صورت کامل و دانلودی در اختیارتان قرار می‌گیرد.'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5 12 6m0 0-4.5 4.5M12 6v12m7-2v3a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-3"/>', 'title' => 'لینک دانلود امن', 'text' => 'هر لینک دانلود امضاشده و موقت است؛ با تنظیم دقیق سهمیه و تاریخ انقضا.'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/>', 'title' => 'پشتیبانی تیکتی', 'text' => 'سوالات و مشکلات را داخل پنل کاربری به‌صورت تیکت مطرح کنید و پاسخ سریع بگیرید.'],
                ['icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>', 'title' => 'فعال‌سازی شفاف', 'text' => 'پرداخت کارت به کارت، ثبت درخواست و تأیید ادمین؛ فرایندی ساده و بدون واسطه.'],
            ] as $f)
                <div class="card group p-6 transition hover:-translate-y-1 hover:shadow-lg hover:shadow-primary-500/10">
                    <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-primary-500/10 text-primary-500 transition group-hover:bg-primary-500 group-hover:text-white dark:bg-primary-500/15 dark:text-primary-300">
                        <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">{!! $f['icon'] !!}</svg>
                    </span>
                    <h3 class="mb-2 font-bold">{{ $f['title'] }}</h3>
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ $f['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- آخرین دوره‌ها -->
    <section class="mx-auto max-w-6xl px-4 py-10">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <h2 class="text-2xl font-bold md:text-3xl">آخرین <span class="text-primary-500">دوره‌ها</span></h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">جدیدترین دوره‌های بازی‌سازی آکادمی</p>
            </div>
            <a href="{{ route('courses.index') }}" class="btn-ghost !py-2">همه دوره‌ها</a>
        </div>

        @if($courses->isEmpty())
            @include('components.empty-state', ['title' => 'هنوز دوره‌ای منتشر نشده', 'description' => 'به‌زودی دوره‌های جدید اضافه می‌شوند.'])
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($courses as $course)
                    @include('components.course-card', ['course' => $course, 'filesCount' => $course->files_count])
                @endforeach
            </div>
        @endif
    </section>

    <!-- مراحل -->
    <section class="mx-auto max-w-6xl px-4 py-10">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold md:text-3xl">فرایند <span class="text-primary-500">دریافت دوره</span></h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">در چهار مرحله ساده به دوره دسترسی پیدا کنید</p>
        </div>
        <div class="grid gap-5 md:grid-cols-4">
            @foreach([
                ['n' => '۱', 'title' => 'انتخاب دوره', 'text' => 'از میان دوره‌ها، دوره مناسب خود را انتخاب کنید.'],
                ['n' => '۲', 'title' => 'واریز کارت به کارت', 'text' => 'مبلغ دوره را به شماره کارت اعلام‌شده واریز کنید.'],
                ['n' => '۳', 'title' => 'ثبت درخواست', 'text' => 'فرم درخواست دسترسی را با شماره پیگیری واریز ثبت کنید.'],
                ['n' => '۴', 'title' => 'تأیید و دانلود', 'text' => 'پس از تأیید ادمین، فایل‌ها را با لینک امن دانلود کنید.'],
            ] as $step)
                <div class="card relative p-6 text-center">
                    <span class="absolute -top-4 right-1/2 flex h-9 w-9 translate-x-1/2 items-center justify-center rounded-xl bg-primary-500 font-bold text-white neon-glow-sm">{{ $step['n'] }}</span>
                    <h3 class="mt-4 mb-2 font-bold">{{ $step['title'] }}</h3>
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- CTA -->
    <section class="mx-auto max-w-6xl px-4 py-12">
        <div class="relative overflow-hidden rounded-3xl bg-primary-600 p-10 text-center text-white neon-glow md:p-14">
            <div class="grid-bg absolute inset-0 opacity-30"></div>
            <h2 class="relative text-2xl font-bold md:text-3xl">آماده‌اید اولین بازی خود را بسازید؟</h2>
            <p class="relative mx-auto mt-3 max-w-xl text-sm leading-7 opacity-90 md:text-base md:leading-8">
                همین حالا ثبت‌نام کنید و مسیر حرفه‌ای بازی‌سازی را با پشتیبانی کامل شروع کنید.
            </p>
            <div class="relative mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('auth.login') }}" class="rounded-xl bg-white px-8 py-3 text-sm font-bold text-primary-700 transition hover:bg-primary-50">ورود با شماره موبایل</a>
                <a href="{{ route('courses.index') }}" class="rounded-xl border border-white/40 px-8 py-3 text-sm font-bold text-white transition hover:bg-white/10">مشاهده دوره‌ها</a>
            </div>
        </div>
    </section>
@endsection
