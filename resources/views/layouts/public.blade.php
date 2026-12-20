<!DOCTYPE html>
<html lang="fa-IR" dir="rtl" data-default-theme="{{ $settings->default_theme ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#10b981">
    @hasSection('seo')
        @yield('seo')
    @else
        {!! seo($SEOData ?? null) !!}
    @endif
    @include('feed::links')
    <script>
        (function () {
            // تم ذخیره‌شده کاربر، در غیر این صورت تم پیش‌فرض از تنظیمات پنل مدیریت
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {}
            if (t !== 'light' && t !== 'dark') {
                t = '{{ $settings->default_theme ?? 'light' }}';
            }
            if (t === 'system') {
                t = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            if (t === 'dark') document.documentElement.classList.add('dark');
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ice font-sans text-slate-800 antialiased dark:bg-night dark:text-slate-300">

    @include('partials.flash')

    <!-- هدر -->
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-white/80 backdrop-blur-md dark:border-white/10 dark:bg-night/80">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <svg class="h-9 w-9 text-primary-500" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><path d="M24 6 2 16l22 10 22-10L24 6Z"/><path d="M11 21.5v9.3c0 1.6.9 3 2.3 3.9 3 1.9 6.9 3.3 10.7 3.3s7.7-1.4 10.7-3.3c1.4-.9 2.3-2.3 2.3-3.9v-9.3L24 28.5 11 21.5Z" opacity=".85"/><path d="M43 17v10" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" fill="none"/></svg>
                <span class="text-lg font-extrabold tracking-tight">{!! str_replace('آکادمی', "<span class='text-primary-500'>آکادمی</span>", e($settings->site_name)) !!}</span>
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="منوی اصلی">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-primary-50 hover:text-primary-700 dark:hover:bg-white/5 dark:hover:text-primary-300 {{ request()->routeIs('home') ? 'bg-primary-50 text-primary-700 dark:bg-white/5 dark:text-primary-300' : 'text-slate-600 dark:text-slate-300' }}">خانه</a>
                <a href="{{ route('courses.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-primary-50 hover:text-primary-700 dark:hover:bg-white/5 dark:hover:text-primary-300 {{ request()->routeIs('courses.*') ? 'bg-primary-50 text-primary-700 dark:bg-white/5 dark:text-primary-300' : 'text-slate-600 dark:text-slate-300' }}">دوره‌ها</a>
                <a href="{{ route('blog.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-primary-50 hover:text-primary-700 dark:hover:bg-white/5 dark:hover:text-primary-300 {{ request()->routeIs('blog.*') ? 'bg-primary-50 text-primary-700 dark:bg-white/5 dark:text-primary-300' : 'text-slate-600 dark:text-slate-300' }}">بلاگ</a>
                <a href="{{ route('about') }}" class="rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-primary-50 hover:text-primary-700 dark:hover:bg-white/5 dark:hover:text-primary-300 {{ request()->routeIs('about') ? 'bg-primary-50 text-primary-700 dark:bg-white/5 dark:text-primary-300' : 'text-slate-600 dark:text-slate-300' }}">درباره ما</a>
            </nav>

            <div class="flex items-center gap-2">
                <button data-theme-toggle class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-primary-400 hover:text-primary-500 dark:border-white/10 dark:text-slate-400" title="تغییر تم" aria-label="تغییر تم">
                    <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
                    <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M3 12h1.5M19.5 12H21M5.6 5.6l1 1M17.3 17.4l1.1 1M5.6 18.4l1-1M17.3 6.6l1.1-1M12 8.2a3.8 3.8 0 1 0 0 7.6 3.8 3.8 0 0 0 0-7.6Z"/></svg>
                </button>

                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-ghost !py-2">پنل مدیریت</a>
                    @else
                        <a href="{{ route('panel.dashboard') }}" class="btn-ghost !py-2">پنل من</a>
                    @endif
                    <form method="POST" action="{{ route('auth.logout') }}" class="hidden md:block">
                        @csrf
                        <button class="rounded-xl px-3 py-2 text-sm text-slate-500 transition hover:text-rose-500 dark:text-slate-400 dark:hover:text-rose-400">خروج</button>
                    </form>
                @else
                    <a href="{{ route('auth.login') }}" class="btn-primary !py-2">ورود / ثبت‌نام</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- فوتر تیره سبزلرنی -->
    <footer class="mt-16 bg-slate-800 text-slate-300 dark:bg-night-soft">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 sm:grid-cols-2 md:grid-cols-4">
            <div class="md:col-span-2">
                <div class="mb-3 flex items-center gap-2">
                    <svg class="h-8 w-8 text-primary-400" viewBox="0 0 48 48" fill="currentColor" aria-hidden="true"><path d="M24 6 2 16l22 10 22-10L24 6Z"/><path d="M11 21.5v9.3c0 1.6.9 3 2.3 3.9 3 1.9 6.9 3.3 10.7 3.3s7.7-1.4 10.7-3.3c1.4-.9 2.3-2.3 2.3-3.9v-9.3L24 28.5 11 21.5Z" opacity=".85"/><path d="M43 17v10" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" fill="none"/></svg>
                    <span class="text-base font-extrabold text-white">{{ $settings->site_name }}</span>
                </div>
                <p class="max-w-md text-sm leading-7 text-slate-400">{{ $settings->site_tagline }} — آموزش ساخت بازی با فایل‌های اختصاصی، مجوز دانلود امن و پشتیبانی واقعی.</p>
            </div>
            <div>
                <h3 class="mb-3 text-sm font-bold text-white">دسترسی سریع</h3>
                <ul class="space-y-2 text-sm text-slate-400">
                    <li><a class="transition hover:text-primary-400" href="{{ route('courses.index') }}">همه دوره‌ها</a></li>
                    <li><a class="transition hover:text-primary-400" href="{{ route('blog.index') }}">بلاگ آموزشی</a></li>
                    <li><a class="transition hover:text-primary-400" href="{{ route('about') }}">درباره ما</a></li>
                    <li><a class="transition hover:text-primary-400" href="{{ route('seo.sitemap') }}">نقشه سایت (Sitemap)</a></li>
                    @auth
                        <li><a class="transition hover:text-primary-400" href="{{ route('panel.tickets.index') }}">پشتیبانی و تیکت</a></li>
                    @endauth
                    @guest
                        <li><a class="transition hover:text-primary-400" href="{{ route('auth.login') }}">ورود / ثبت‌نام</a></li>
                    @endguest
                </ul>
            </div>
            <div>
                <h3 class="mb-3 text-sm font-bold text-white">ارتباط با ما</h3>
                <ul class="space-y-2 text-sm text-slate-400">
                    @if($settings->contact_email)<li>ایمیل: {{ $settings->contact_email }}</li>@endif
                    @if($settings->contact_phone)<li>تلفن: {{ fa($settings->contact_phone) }}</li>@endif
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs text-slate-500">
            © {{ fa(\Morilog\Jalali\Jalalian::now()->getYear()) }} {{ $settings->site_name }} — تمامی حقوق محفوظ است.
        </div>
    </footer>

    @yield('modals')
</body>
</html>
