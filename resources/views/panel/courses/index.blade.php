@extends('layouts.panel')

@section('title', 'دوره‌های من')
@section('panel_title', 'دوره‌های من')

@section('content')
    @if($permissions->isEmpty())
        @include('components.empty-state', [
            'title' => 'هنوز دوره‌ای فعال نکرده‌اید',
            'description' => 'از صفحه دوره‌ها، دوره مورد نظر را انتخاب کنید و درخواست فعال‌سازی ثبت کنید.',
            'action' => '<a href="'.route('courses.index').'" class="btn-primary">مشاهده دوره‌ها</a>',
        ])
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($permissions as $p)
                @php($expired = $p->isExpired())
                <div class="card overflow-hidden">
                    <div class="relative h-28 {{ $p->course->cover_path ? '' : 'grid-bg' }}">
                        @if($p->course->cover_path)
                            <img src="{{ asset('storage/'.$p->course->cover_path) }}" class="h-full w-full object-cover" alt="">
                        @else
                            <div class="absolute inset-0 bg-gradient-to-bl from-primary-600 via-primary-500 to-accent-500 opacity-90"></div>
                        @endif
                        <div class="absolute right-3 top-3">
                            @if($p->status->value === 'revoked')
                                @include('components.badge', ['color' => 'rose', 'slot' => 'لغو شده'])
                            @elseif($expired)
                                @include('components.badge', ['color' => 'amber', 'slot' => 'منقضی'])
                            @elseif($p->isExhausted())
                                @include('components.badge', ['color' => 'amber', 'slot' => 'سهمیه تمام'])
                            @else
                                @include('components.badge', ['color' => 'emerald', 'slot' => 'فعال'])
                            @endif
                        </div>
                    </div>
                    <div class="p-5">
                        <h3 class="mb-2 font-bold">{{ $p->course->title }}</h3>
                        <div class="mb-4 space-y-1 text-xs text-slate-500 dark:text-slate-400">
                            <div>انقضا: <span class="font-semibold text-slate-600 dark:text-slate-300">{{ $p->expires_at ? jdate($p->expires_at).' ('.fa(\App\Support\Persian::daysLeft($p->expires_at)).' روز)' : 'بدون انقضا' }}</span></div>
                            <div>دانلود: <span class="font-semibold text-slate-600 dark:text-slate-300">{{ fa($p->used_downloads) }}/{{ $p->max_downloads ? fa($p->max_downloads) : '∞' }}</span></div>
                        </div>
                        <a href="{{ route('panel.courses.show', $p->course) }}" class="btn-ghost w-full text-xs">مشاهده فایل‌ها و دانلود</a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if($requests->isNotEmpty())
        <div class="card mt-8 overflow-hidden">
            <div class="p-5">
                <h3 class="font-bold">درخواست‌های اخیر من</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">دوره</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">شماره پیگیری</th>
                            <th class="table-th">تاریخ ثبت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($requests as $r)
                            <tr class="table-row-hover">
                                <td class="table-td font-semibold">{{ $r->course->title }}</td>
                                <td class="table-td">
                                    @if($r->status->value === 'pending')
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار بررسی'])
                                    @elseif($r->status->value === 'approved')
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'تأیید شد'])
                                    @else
                                        @include('components.badge', ['color' => 'rose', 'slot' => 'رد شد'])
                                    @endif
                                </td>
                                <td class="table-td text-xs text-slate-500" dir="ltr">{{ $r->tracking_code ?: '—' }}</td>
                                <td class="table-td text-xs">{{ jdate($r->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
