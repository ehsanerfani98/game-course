@extends('layouts.panel')

@section('title', 'تیکت: '.$ticket->subject)
@section('panel_title', 'تیکت: '.$ticket->subject)

@section('content')
    <a href="{{ route('admin.tickets.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-primary-500 dark:text-slate-400">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
        بازگشت به تیکت‌ها
    </a>

    <div class="card mb-6 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <h2 class="font-bold">{{ $ticket->subject }}</h2>
                @if($ticket->status->value === 'open')
                    @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار پاسخ'])
                @elseif($ticket->status->value === 'answered')
                    @include('components.badge', ['color' => 'sky', 'slot' => 'پاسخ داده شد'])
                @else
                    @include('components.badge', ['color' => 'slate', 'slot' => 'بسته شده'])
                @endif
            </div>
            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-400">کاربر:
                    <a href="{{ route('admin.users.show', $ticket->user) }}" class="font-bold text-primary-500 hover:underline">{{ $ticket->user->displayName() }}</a>
                </span>
                <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}">
                    @csrf
                    <input type="hidden" name="status" value="{{ $ticket->status->value === 'closed' ? 'open' : 'closed' }}">
                    <button type="submit" class="btn-ghost !py-2 text-xs">
                        {{ $ticket->status->value === 'closed' ? 'بازگشایی تیکت' : 'بستن تیکت' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- گفتگو -->
    <div class="space-y-4">
        @foreach($ticket->messages as $message)
            @include('partials.ticket-message', ['message' => $message, 'showStaffName' => true])
        @endforeach
    </div>

    <div class="card mt-6 p-5">
        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.tickets.reply', $ticket) }}">
            @csrf
            <label class="label-base">پاسخ پشتیبانی</label>
            <textarea name="body" rows="4" required maxlength="5000" class="input-base" placeholder="پاسخ خود را بنویسید..."></textarea>
            <div class="mt-3">
                <input type="file" name="attachment" accept="image/png,image/jpeg,image/jpg,image/webp,image/gif" class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                <p class="mt-1 text-xs text-slate-400">می‌توانید تصویر پیوست کنید (اختیاری) — حداکثر ۴ مگابایت</p>
                @error('attachment')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
            </div>
            <div class="mt-3">
                <button type="submit" class="btn-primary">ارسال پاسخ</button>
            </div>
        </form>
    </div>
@endsection
