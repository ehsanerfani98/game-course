<!DOCTYPE html>
<html lang="fa-IR" dir="rtl" data-default-theme="{{ $settings->default_theme ?? 'light' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'پنل') | {{ $settings->site_name }}</title>
    <script>
        (function () {
            // تم ذخیره‌شده کاربر، در غیر این صورت تم پیش‌فرض از تنظیمات پنل مدیریت
            var t = null;
            try { t = localStorage.getItem('theme'); } catch (e) {
                t = null;
            }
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

    <!-- پس‌زمینه سایدبار در موبایل -->
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-black/50 backdrop-blur-sm md:hidden"></div>

    <div class="flex min-h-screen">

        <!-- سایدبار -->
        <aside id="panel-sidebar"
               class="fixed inset-y-0 right-0 z-50 w-64 translate-x-full transform border-l border-slate-200/70 bg-white transition-transform duration-300 dark:border-white/10 dark:bg-night-soft md:sticky md:top-0 md:h-screen md:translate-x-0 md:shrink-0">
            <div class="flex h-16 items-center gap-2.5 border-b border-slate-200/70 px-5 dark:border-white/10">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-bl from-primary-600 to-accent-500 text-white neon-glow-sm">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12h4m-2-2v4m7-3h.01M17 13h.01M7.7 5h8.6c2.9 0 5.3 2.3 5.7 5.2l.5 3.7c.3 2.2-1.4 4.1-3.6 4.1-1 0-2-.5-2.7-1.3l-.9-1.2a2.5 2.5 0 0 0-4-.2l-.9 1.1a3.5 3.5 0 0 1-2.7 1.3c-2.2 0-3.9-1.9-3.6-4.1l.5-3.7C4.7 7.3 7 5 9.9 5H7.7Z" transform="translate(-1.3 -0.5)"/></svg>
                </span>
                <div>
                    <div class="text-sm font-bold">{{ $settings->site_name }}</div>
                    <div class="text-[11px] text-slate-400">{{ auth()->user()->isAdmin() ? 'پنل مدیریت' : 'پنل کاربری' }}</div>
                </div>
            </div>

            <nav class="space-y-1 overflow-y-auto p-3 text-sm" style="max-height: calc(100vh - 4.5rem);">
                @php($p = auth()->user())
                <a href="{{ route('panel.dashboard') }}" class="sidebar-link {{ request()->routeIs('panel.dashboard') ? 'active' : '' }}">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.7 4.9 12 3l8.3 1.9a1 1 0 0 1 .7 1V11c0 5.2-3.6 9.3-9 10-5.4-.7-9-4.8-9-10V5.9a1 1 0 0 1 .7-1Z"/></svg>
                    داشبورد
                </a>
                <a href="{{ route('panel.courses.index') }}" class="sidebar-link {{ request()->routeIs('panel.courses.*') ? 'active' : '' }}">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a2 2 0 0 1 2 2v13.5a1.5 1.5 0 0 1-1.5 1.5H6.5A2.5 2.5 0 0 1 4 17.5v-12Zm3 0h9v4H7v-4Zm0 8h4m-4 4h4"/></svg>
                    دوره‌های من
                </a>
                <a href="{{ route('panel.tickets.index') }}" class="sidebar-link {{ request()->routeIs('panel.tickets.*') ? 'active' : '' }}">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-4.4-7.7c1.4.9 1.6 2.7.5 3.8l-.4.4a2 2 0 0 0 0 2.9l.5.5c1.1 1.1.9 2.9-.5 3.8A9 9 0 0 1 21 12Z"/></svg>
                    تیکت پشتیبانی
                </a>
                <a href="{{ route('panel.comments.index') }}" class="sidebar-link {{ request()->routeIs('panel.comments.*') ? 'active' : '' }}">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/></svg>
                    نظرات من
                </a>
                <a href="{{ route('panel.profile.edit') }}" class="sidebar-link {{ request()->routeIs('panel.profile.*') ? 'active' : '' }}">
                    <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-11.7 13a8 8 0 0 1 15.4 0"/></svg>
                    پروفایل
                </a>

                @if($p->isAdmin())
                    <div class="pt-3 pb-1 pr-3 text-[11px] font-bold text-slate-400">مدیریت</div>
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10Zm0 8h8v-5H3v5Zm10 0h8V11h-8v10Zm0-18v5h8V3h-8Z"/></svg>
                        داشبورد مدیریت
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-12 13a8 8 0 0 1 16 0m-2.5-8.5a4 4 0 1 0-3-6.9"/></svg>
                        کاربران
                    </a>
                    <a href="{{ route('admin.courses.index') }}" class="sidebar-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5A5.5 5.5 0 0 0 2.5 10v4a5.5 5.5 0 0 0 9.5 3.8A5.5 5.5 0 0 0 21.5 14v-4A5.5 5.5 0 0 0 12 6.5Zm-1.5 5.5v-3m3 3v-3m-6.8 6h.01m13.6 0h.01"/></svg>
                        دوره‌ها
                    </a>
                    <a href="{{ route('admin.requests.index') }}" class="sidebar-link {{ request()->routeIs('admin.requests.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/></svg>
                        درخواست‌های دسترسی
                    </a>
                    <a href="{{ route('admin.permissions.index') }}" class="sidebar-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18v3h3l6.3-6.3a4 4 0 0 0 5.4-5.4L15 12l-3-3 2.7-2.7Z"/></svg>
                        مجوزهای دانلود
                    </a>
                    <a href="{{ route('admin.tickets.index') }}" class="sidebar-link {{ request()->routeIs('admin.tickets.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/></svg>
                        تیکت‌ها
                    </a>
                    <a href="{{ route('admin.comments.index') }}" class="sidebar-link {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></svg>
                        نظرات دوره‌ها
                        @if($pendingComments = \App\Models\CourseComment::where('status', 'pending')->count())
                            <span class="mr-auto rounded-full bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold text-amber-600 dark:text-amber-300">{{ fa($pendingComments) }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.blog.index') }}" class="sidebar-link {{ request()->routeIs('admin.blog.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>
                        بلاگ
                    </a>
                    <a href="{{ route('admin.downloads.index') }}" class="sidebar-link {{ request()->routeIs('admin.downloads.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                        لاگ دانلودها
                    </a>
                    <a href="{{ route('admin.media.index') }}" class="sidebar-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 7.5A1.5 1.5 0 0 1 5 6h4l2-2h6a1.5 1.5 0 0 1 1.5 1.5V18A1.5 1.5 0 0 1 17 19.5H5A1.5 1.5 0 0 1 3.5 18v-10.5Zm4.5 6.5 2.5-3 3.5 4.5 1.5-2 2.5 3.5m-6.7-8.7a1 1 0 1 1-2 0 1 1 0 0 1 2 0Z"/></svg>
                        رسانه
                    </a>
                    <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7.4-3a7.4 7.4 0 0 0-.1-1.2l2-1.6-2-3.4-2.4 1a7.4 7.4 0 0 0-2-1.2L14.5 2h-5L9 4.6a7.4 7.4 0 0 0-2 1.2l-2.4-1-2 3.4 2 1.6a7.6 7.6 0 0 0 0 2.4l-2 1.6 2 3.4 2.4-1a7.4 7.4 0 0 0 2 1.2L9.5 22h5l.4-2.6a7.4 7.4 0 0 0 2-1.2l2.4 1 2-3.4-2-1.6c.1-.4.1-.8.1-1.2Z"/></svg>
                        تنظیمات
                    </a>
                @endif

                <div class="mt-4 border-t border-slate-200/70 pt-3 dark:border-white/10">
                    <form method="POST" action="{{ route('auth.logout') }}">
                        @csrf
                        <button type="submit" class="sidebar-link w-full text-rose-500 hover:bg-rose-500/10 hover:text-rose-500">
                            <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m0 0 4-4m-4 4 4 4m5-13h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5"/></svg>
                            خروج از حساب
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- محتوای اصلی -->
        <div class="flex min-w-0 flex-1 flex-col">

            <!-- نوار بالای پنل -->
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-3 border-b border-slate-200/70 bg-white/80 px-4 backdrop-blur-md dark:border-white/10 dark:bg-night/80">
                <div class="flex items-center gap-3">
                    <button data-sidebar-toggle class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 md:hidden dark:border-white/10 dark:text-slate-400" aria-label="منو">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-base font-bold">@yield('panel_title', 'داشبورد')</h1>
                </div>
                <div class="flex items-center gap-2">
                    <button data-theme-toggle class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 text-slate-500 transition hover:border-primary-400 hover:text-primary-500 dark:border-white/10 dark:text-slate-400" title="تغییر تم" aria-label="تغییر تم">
                        <svg class="h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
                        <svg class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5M12 19.5V21M3 12h1.5M19.5 12H21M5.6 5.6l1 1M17.3 17.4l1.1 1M5.6 18.4l1-1M17.3 6.6l1.1-1M12 8.2a3.8 3.8 0 1 0 0 7.6 3.8 3.8 0 0 0 0-7.6Z"/></svg>
                    </button>
                    <a href="{{ route('home') }}" class="btn-ghost !py-2 hidden sm:inline-flex">مشاهده سایت</a>
                    <div class="flex h-9 items-center gap-2 rounded-xl border border-slate-200 px-3 dark:border-white/10">
                        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span class="text-xs font-semibold">{{ auth()->user()->displayName() }}</span>
                    </div>
                </div>
            </header>

            <main class="mx-auto w-full max-w-7xl flex-1 p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
