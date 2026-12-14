@extends('layouts.public')

@section('title', 'خانه')

@section('content')
    <!-- هیرو سبک سبزلرن -->
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-24 left-1/4 h-64 w-64 rounded-full bg-primary-500/10 blur-3xl"></div>
        <div class="pointer-events-none absolute top-32 -right-16 h-64 w-64 rounded-full bg-accent-500/10 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 pb-14 pt-14 md:pt-20">
            <div class="grid items-center gap-10 lg:grid-cols-2">
                <div>
                    <h1 class="text-4xl font-extrabold leading-[1.4] text-slate-800 md:text-5xl md:leading-[1.35] dark:text-slate-100">
                        {!! highlighted($settings->home_hero_title, 'از صفر تا {ساخت بازی} واقعی') !!}
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-8 text-slate-500 md:text-lg md:leading-9 dark:text-slate-400">
                        {{ $settings->home_hero_subtitle ?: $settings->site_tagline.' — دوره‌های پروژه‌محور با فایل‌های کامل، سورس‌کدها و پشتیبانی واقعی؛ دسترسی پس از تأیید پرداخت، در چند دقیقه فعال می‌شود.' }}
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

                <!-- تصویر کنار هدر (از تنظیمات پنل مدیریت) -->
                <div class="relative mx-auto hidden w-full max-w-md lg:block">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-bl from-primary-500/20 via-transparent to-accent-500/20 blur-xl"></div>
                    <div class="relative overflow-hidden p-2">
                        @if($settings->home_hero_image)
                            <img src="{{ asset('uploads/'.$settings->home_hero_image) }}" alt="{{ $settings->site_name }}" class="aspect-[4/3] w-full rounded-2xl object-fill">
                        @else
                            <div class="grid-bg relative flex aspect-[4/3] w-full items-center justify-center rounded-2xl bg-gradient-to-bl from-primary-600 via-primary-500 to-accent-500">
                                <svg class="h-24 w-24 text-white/90 animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.2"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.2 5.6 16.8a1 1 0 0 0 .8 1.6h11.2a1 1 0 0 0 .8-1.6l-1.9-2.6M7.5 14.2a1 1 0 0 0 .9.6h7.2a1 1 0 0 0 .9-.6M7.5 14.2l2-3.2m7 3.2-2-3.2m-5 3.2h10M12 3.4 9.5 11h5L12 3.4Z"/></svg>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ویژگی‌ها -->
    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold md:text-3xl">{!! highlighted($settings->home_features_title, 'چرا {'.$settings->site_name.'}؟') !!}</h2>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @php($homeFeatures = $settings->homeFeatures())
            @foreach([
                '<path stroke-linecap="round" stroke-linejoin="round" d="M20.3 13.9 19.7 10c-.3-2.2-2.1-3.9-4.3-3.9H8.6c-2.2 0-4 1.7-4.3 3.9l-.6 3.9c-.2 1.6 1 3.1 2.7 3.1 1.1 0 2.1-.6 2.6-1.6l.3-.6c.4-.8 1.2-1.3 2.1-1.3h1.2c.9 0 1.7.5 2.1 1.3l.3.6c.5 1 1.5 1.6 2.6 1.6 1.7 0 3-1.5 2.7-3.1Z"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5 12 6m0 0-4.5 4.5M12 6v12m7-2v3a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-3"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/>',
                '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
            ] as $i => $featureIcon)
                <div class="card group p-6 transition hover:-translate-y-1 hover:shadow-lg hover:shadow-primary-500/10">
                    <span class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-primary-500/10 text-primary-500 transition group-hover:bg-primary-500 group-hover:text-white dark:bg-primary-500/15 dark:text-primary-300">
                        <svg class="h-5.5 w-5.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6">{!! $featureIcon !!}</svg>
                    </span>
                    <h3 class="mb-2 font-bold">{{ $homeFeatures[$i]['title'] }}</h3>
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ $homeFeatures[$i]['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- آخرین دوره‌ها -->
    <section class="mx-auto max-w-7xl px-4 py-10">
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
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($courses as $course)
                    @include('components.course-card', ['course' => $course, 'filesCount' => $course->files_count])
                @endforeach
            </div>
        @endif
    </section>

    <!-- آخرین مقالات بلاگ -->
    @if($posts->isNotEmpty())
        <section class="mx-auto max-w-7xl px-4 py-10">
            <div class="mb-8 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-bold md:text-3xl">آخرین <span class="text-primary-500">مقالات بلاگ</span></h2>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">ترفندها و آموزش‌های رایگان بازی‌سازی</p>
                </div>
                <a href="{{ route('blog.index') }}" class="btn-ghost !py-2">همه مقالات</a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $post)
                    <article class="card group flex flex-col overflow-hidden transition hover:shadow-lg">
                        <a href="{{ route('blog.show', $post) }}" class="relative block h-40 overflow-hidden {{ $post->cover_path ? '' : 'grid-bg' }}">
                            @if($post->cover_path)
                                <img src="{{ asset('uploads/'.$post->cover_path) }}" alt="{{ $post->title }}" class="h-full w-full object-fill transition duration-500 group-hover:scale-105">
                            @else
                                <span class="flex h-full w-full items-center justify-center text-primary-300">
                                    <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>
                                </span>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-2 text-xs text-slate-400">{{ $post->displayDate() }}</div>
                            <h3 class="mb-2 text-base font-bold leading-7 text-slate-800 transition group-hover:text-primary-600 dark:text-slate-100 dark:group-hover:text-primary-300">
                                <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="flex-1 text-xs leading-6 text-slate-500 dark:text-slate-400">
                                {{ $post->subtitle ?: \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->body ?: ''), 100) }}
                            </p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    <!-- مراحل -->
    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="mb-8 text-center">
            <h2 class="text-2xl font-bold md:text-3xl">{!! highlighted($settings->home_steps_title, 'فرایند {دریافت دوره}') !!}</h2>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">{{ $settings->home_steps_subtitle ?: 'در چهار مرحله ساده به دوره دسترسی پیدا کنید' }}</p>
        </div>
        <div class="grid gap-5 md:grid-cols-4">
            @php($homeSteps = $settings->homeSteps())
            @foreach($homeSteps as $i => $step)
                <div class="card relative p-6 text-center">
                    <span class="absolute -top-4 right-1/2 flex h-9 w-9 translate-x-1/2 items-center justify-center rounded-xl bg-primary-500 font-bold text-white neon-glow-sm">{{ fa($i + 1) }}</span>
                    <h3 class="mt-4 mb-2 font-bold">{{ $step['title'] }}</h3>
                    <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ $step['text'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <!-- CTA -->
    <section class="mx-auto max-w-7xl px-4 py-12">
        <div class="relative overflow-hidden rounded-3xl bg-primary-600 p-10 text-center text-white neon-glow md:p-14">
            <div class="grid-bg absolute inset-0 opacity-30"></div>
            <h2 class="relative text-2xl font-bold md:text-3xl">{{ $settings->home_cta_title ?: 'آماده‌اید اولین بازی خود را بسازید؟' }}</h2>
            <p class="relative mx-auto mt-3 max-w-xl text-sm leading-7 opacity-90 md:text-base md:leading-8">
                {{ $settings->home_cta_text ?: 'همین حالا ثبت‌نام کنید و مسیر حرفه‌ای بازی‌سازی را با پشتیبانی کامل شروع کنید.' }}
            </p>
            <div class="relative mt-7 flex flex-wrap justify-center gap-3">
                <a href="{{ route('auth.login') }}" class="rounded-xl bg-white px-8 py-3 text-sm font-bold text-primary-700 transition hover:bg-primary-50">ورود با شماره موبایل</a>
                <a href="{{ route('courses.index') }}" class="rounded-xl border border-white/40 px-8 py-3 text-sm font-bold text-white transition hover:bg-white/10">مشاهده دوره‌ها</a>
            </div>
        </div>
    </section>
@endsection
