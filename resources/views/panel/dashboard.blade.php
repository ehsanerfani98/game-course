@extends('layouts.panel')

@section('title', 'داشبورد')
@section('panel_title', 'داشبورد')

@section('content')
    <div class="mb-6 rounded-2xl bg-gradient-to-bl from-primary-600 via-primary-500 to-accent-500 p-6 text-white neon-glow">
        <h2 class="text-lg font-bold">{{ auth()->user()->displayName() }} عزیز، خوش آمدید 👋</h2>
        <p class="mt-1 text-sm opacity-90">از اینجا دوره‌های خریداری‌شده، مجوز دانلود و تیکت‌های پشتیبانی خود را مدیریت کنید.</p>
    </div>

    <div class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @include('components.stat-card', [
            'title' => 'دوره‌های فعال',
            'value' => fa($stats['active_courses']),
            'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 0 1 6.5 3H18a2 2 0 0 1 2 2v13.5a1.5 1.5 0 0 1-1.5 1.5H6.5A2.5 2.5 0 0 1 4 17.5v-12Z"/></svg>',
        ])
        @include('components.stat-card', [
            'title' => 'دانلودهای باقیمانده',
            'value' => $stats['remaining_downloads'] >= 9999 ? '∞' : fa($stats['remaining_downloads']),
            'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>',
        ])
        @include('components.stat-card', [
            'title' => 'تیکت‌های باز',
            'value' => fa($stats['open_tickets']),
            'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 3h5m5 2.5V7a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v13l4-3h5a4 4 0 0 0 4-3.5Z"/></svg>',
        ])
        @include('components.stat-card', [
            'title' => 'درخواست‌های در انتظار',
            'value' => fa($stats['pending_requests']),
            'icon' => '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>',
        ])
    </div>

    @if($stats['pending_requests'] > 0)
        <div class="mb-6 rounded-xl border border-amber-500/30 bg-amber-500/10 p-4 text-sm text-amber-600 dark:text-amber-300">
            شما {{ fa($stats['pending_requests']) }} درخواست فعال‌سازی در انتظار بررسی دارید؛ پس از تأیید ادمین، دسترسی دانلود فعال می‌شود.
        </div>
    @endif

    <div class="card overflow-hidden">
        <div class="flex items-center justify-between p-5">
            <h3 class="font-bold">دسترسی‌ها و مجوزهای دانلود</h3>
            <a href="{{ route('panel.courses.index') }}" class="text-xs font-semibold text-primary-500 hover:underline">همه دوره‌ها</a>
        </div>

        @if($permissions->isEmpty())
            <div class="border-t border-slate-100 p-8 text-center text-sm text-slate-400 dark:border-white/5">
                هنوز دسترسی به دوره‌ای ندارید.
                <a href="{{ route('courses.index') }}" class="mr-1 font-semibold text-primary-500 hover:underline">مشاهده دوره‌ها</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">دوره</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">تاریخ انقضا</th>
                            <th class="table-th">مصرف دانلود</th>
                            <th class="table-th"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permissions as $p)
                            @php($expired = $p->isExpired())
                            <tr class="table-row-hover">
                                <td class="table-td font-semibold">{{ $p->course->title }}</td>
                                <td class="table-td">
                                    @if($p->status->value === 'revoked')
                                        @include('components.badge', ['color' => 'rose', 'slot' => 'لغو شده'])
                                    @elseif($expired)
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'منقضی'])
                                    @elseif($p->isExhausted())
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'سهمیه تمام شد'])
                                    @else
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'فعال'])
                                    @endif
                                </td>
                                <td class="table-td text-xs">
                                    @if($p->expires_at)
                                        {{ jdate($p->expires_at) }}
                                        <span class="text-slate-400">({{ fa(\App\Support\Persian::daysLeft($p->expires_at)) }} روز)</span>
                                    @else
                                        بدون انقضا
                                    @endif
                                </td>
                                <td class="table-td">
                                    @if($p->max_downloads)
                                        <div class="flex w-36 items-center gap-2">
                                            <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-slate-200 dark:bg-white/10">
                                                <div class="h-full rounded-full {{ $p->remainingDownloads() === 0 ? 'bg-rose-500' : 'bg-gradient-to-l from-primary-500 to-accent-400' }}" style="width: {{ min(100, round($p->used_downloads / max(1, $p->max_downloads) * 100)) }}%"></div>
                                            </div>
                                            <span class="text-xs text-slate-500">{{ fa($p->used_downloads) }}/{{ fa($p->max_downloads) }}</span>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">{{ fa($p->used_downloads) }} دانلود — نامحدود</span>
                                    @endif
                                </td>
                                <td class="table-td">
                                    <a href="{{ route('panel.courses.show', $p->course) }}" class="btn-ghost !px-3 !py-1.5 text-xs">مشاهده فایل‌ها</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
