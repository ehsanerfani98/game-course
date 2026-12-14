@extends('layouts.panel')

@section('title', 'داشبورد مدیریت')
@section('panel_title', 'داشبورد مدیریت')

@section('content')
    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @include('components.stat-card', ['title' => 'کاربران', 'value' => fa($stats['users']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-11.7 13a8 8 0 0 1 15.4 0"/></svg>'])
        @include('components.stat-card', ['title' => 'دوره‌ها', 'value' => fa($stats['courses']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a2 2 0 0 1 2 2v13.5a1.5 1.5 0 0 1-1.5 1.5H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/></svg>'])
        @include('components.stat-card', ['title' => 'درخواست‌های در انتظار', 'value' => fa($stats['pending_requests']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>'])
        @include('components.stat-card', ['title' => 'تیکت‌های باز', 'value' => fa($stats['open_tickets']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/></svg>'])
        @include('components.stat-card', ['title' => 'مجوزهای فعال', 'value' => fa($stats['active_permissions']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18v3h3l6.3-6.3a4 4 0 0 0 5.4-5.4L15 12l-3-3 2.7-2.7Z"/></svg>'])
        @include('components.stat-card', ['title' => 'دانلود امروز', 'value' => fa($stats['downloads_today']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>'])
        @include('components.stat-card', ['title' => 'مجموع دانلودها', 'value' => fa($stats['downloads_total']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13h8V3H3v10Zm0 8h8v-5H3v5Zm10 0h8V11h-8v10Zm0-18v5h8V3h-8Z"/></svg>'])
        @include('components.stat-card', ['title' => 'نظرات در انتظار تأیید', 'value' => fa($stats['pending_comments']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></svg>'])
        @include('components.stat-card', ['title' => 'مقالات بلاگ', 'value' => fa($stats['blog_posts']), 'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>'])
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <!-- درخواست‌های اخیر -->
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between p-5">
                <h3 class="font-bold">درخواست‌های در انتظار</h3>
                <a href="{{ route('admin.requests.index') }}" class="text-xs font-semibold text-primary-500 hover:underline">همه</a>
            </div>
            @if($recentRequests->isEmpty())
                <div class="border-t border-slate-100 p-6 text-center text-sm text-slate-400 dark:border-white/5">درخواست در انتظاری وجود ندارد.</div>
            @else
                <ul class="divide-y divide-slate-100 dark:divide-white/5">
                    @foreach($recentRequests as $r)
                        <li class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold">{{ $r->user->displayName() }} → {{ $r->course->title }}</div>
                                <div class="mt-0.5 text-xs text-slate-400">{{ fa_date($r->created_at) }} @if($r->tracking_code) • پیگیری: {{ fa($r->tracking_code) }} @endif</div>
                            </div>
                            <div class="flex shrink-0 gap-2">
                                <a href="{{ route('admin.requests.index') }}" class="btn-ghost !px-3 !py-1.5 text-xs">بررسی</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- تیکت‌های اخیر -->
        <div class="card overflow-hidden">
            <div class="flex items-center justify-between p-5">
                <h3 class="font-bold">تیکت‌های باز</h3>
                <a href="{{ route('admin.tickets.index') }}" class="text-xs font-semibold text-primary-500 hover:underline">همه</a>
            </div>
            @if($recentTickets->isEmpty())
                <div class="border-t border-slate-100 p-6 text-center text-sm text-slate-400 dark:border-white/5">تیکت بازی وجود ندارد.</div>
            @else
                <ul class="divide-y divide-slate-100 dark:divide-white/5">
                    @foreach($recentTickets as $t)
                        <li class="flex items-center justify-between gap-3 px-5 py-3.5">
                            <div class="min-w-0">
                                <div class="truncate text-sm font-semibold">{{ $t->subject }}</div>
                                <div class="mt-0.5 text-xs text-slate-400">{{ $t->user->displayName() }} • {{ fa_date($t->last_reply_at) }}</div>
                            </div>
                            <div class="shrink-0">
                                @if($t->status->value === 'open')
                                    @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار'])
                                @else
                                    @include('components.badge', ['color' => 'sky', 'slot' => 'پاسخ داده شد'])
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    <!-- آخرین دانلودها -->
    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between p-5">
            <h3 class="font-bold">آخرین دانلودها</h3>
            <a href="{{ route('admin.downloads.index') }}" class="text-xs font-semibold text-primary-500 hover:underline">همه</a>
        </div>
        @if($recentDownloads->isEmpty())
            <div class="border-t border-slate-100 p-6 text-center text-sm text-slate-400 dark:border-white/5">دانلودی ثبت نشده است.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">کاربر</th>
                            <th class="table-th">فایل</th>
                            <th class="table-th">دوره</th>
                            <th class="table-th">تاریخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentDownloads as $log)
                            <tr class="table-row-hover">
                                <td class="table-td text-sm font-semibold">{{ $log->user->displayName() }}</td>
                                <td class="table-td text-xs">{{ $log->file->title }}</td>
                                <td class="table-td text-xs text-slate-500">{{ $log->course->title }}</td>
                                <td class="table-td text-xs">{{ fa_datetime($log->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- نظرات در انتظار تأیید -->
    <div class="card mt-6 overflow-hidden">
        <div class="flex items-center justify-between p-5">
            <h3 class="font-bold">نظرات در انتظار تأیید</h3>
            <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-primary-500 hover:underline">همه</a>
        </div>
        @if($recentComments->isEmpty())
            <div class="border-t border-slate-100 p-6 text-center text-sm text-slate-400 dark:border-white/5">نظر در انتظار تأیید وجود ندارد.</div>
        @else
            <ul class="divide-y divide-slate-100 dark:divide-white/5">
                @foreach($recentComments as $c)
                    <li class="flex items-center justify-between gap-3 px-5 py-3.5">
                        <div class="min-w-0">
                            <div class="truncate text-sm font-semibold">{{ $c->user->displayName() }} روی «{{ $c->course->title }}»</div>
                            <div class="mt-0.5 truncate text-xs text-slate-400">{{ \Illuminate\Support\Str::limit($c->body, 90) }} • {{ fa_date($c->created_at) }}</div>
                        </div>
                        <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}" class="btn-ghost !px-3 !py-1.5 text-xs shrink-0">بررسی</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection
