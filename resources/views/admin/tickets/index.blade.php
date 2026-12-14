@extends('layouts.panel')

@section('title', 'تیکت‌ها')
@section('panel_title', 'مدیریت تیکت‌ها')

@section('content')
    <div class="card mb-6 p-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.tickets.index', ['status' => 'active']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'active' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                فعال ({{ fa($counts['active']) }})
            </a>
            <a href="{{ route('admin.tickets.index', ['status' => 'open']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'open' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                در انتظار پاسخ ({{ fa($counts['open']) }})
            </a>
            <a href="{{ route('admin.tickets.index', ['status' => 'answered']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'answered' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                پاسخ داده شده ({{ fa($counts['answered']) }})
            </a>
            <a href="{{ route('admin.tickets.index', ['status' => 'closed']) }}" class="btn-ghost !py-2 text-xs {{ $status === 'closed' ? '!border-primary-400 !text-primary-600 dark:!text-primary-300' : '' }}">
                بسته شده ({{ fa($counts['closed']) }})
            </a>
        </div>
    </div>

    <div class="card overflow-hidden">
        @if($tickets->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">تیکتی یافت نشد.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">موضوع</th>
                            <th class="table-th">کاربر</th>
                            <th class="table-th">اولویت</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">پیام‌ها</th>
                            <th class="table-th">آخرین پاسخ</th>
                            <th class="table-th"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr class="table-row-hover">
                                <td class="table-td font-semibold">{{ $ticket->subject }}</td>
                                <td class="table-td text-sm">
                                    {{ $ticket->user->displayName() }}
                                    <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ pretty_mobile($ticket->user->mobile) }}</div>
                                </td>
                                <td class="table-td text-xs">{{ $ticket->priority->label() }}</td>
                                <td class="table-td">
                                    @if($ticket->status->value === 'open')
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار پاسخ'])
                                    @elseif($ticket->status->value === 'answered')
                                        @include('components.badge', ['color' => 'sky', 'slot' => 'پاسخ داده شد'])
                                    @else
                                        @include('components.badge', ['color' => 'slate', 'slot' => 'بسته'])
                                    @endif
                                </td>
                                <td class="table-td text-xs">{{ fa($ticket->messages_count) }}</td>
                                <td class="table-td text-xs">{{ $ticket->last_reply_at ? fa_date($ticket->last_reply_at) : '—' }}</td>
                                <td class="table-td"><a href="{{ route('admin.tickets.show', $ticket) }}" class="btn-ghost !px-3 !py-1.5 text-xs">مشاهده</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 pb-5">
                @include('partials.pager', ['paginator' => $tickets])
            </div>
        @endif
    </div>
@endsection
