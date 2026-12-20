@extends('layouts.panel')

@section('title', 'تیکت پشتیبانی')
@section('panel_title', 'تیکت پشتیبانی')

@section('content')
    <!-- ثبت تیکت جدید -->
    <div class="card mb-8 p-6">
        <h3 class="mb-4 font-bold">ثبت تیکت جدید</h3>
        <form method="POST" enctype="multipart/form-data" action="{{ route('panel.tickets.store') }}">
            @csrf
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label class="label-base">موضوع</label>
                    <input type="text" name="subject" required maxlength="200" class="input-base" placeholder="موضوع تیکت را بنویسید..." value="{{ old('subject') }}">
                    @error('subject')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label-base">اولویت</label>
                    <select name="priority" class="input-base">
                        @foreach(\App\Enums\TicketPriority::cases() as $p)
                            <option value="{{ $p->value }}" {{ old('priority') === $p->value ? 'selected' : '' }}>{{ $p->label() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="label-base">متن پیام</label>
                    <textarea name="body" rows="4" required maxlength="5000" class="input-base" placeholder="شرح کامل درخواست یا مشکل...">{{ old('body') }}</textarea>
                    @error('body')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="label-base">تصویر پیوست (اختیاری)</label>
                    <input type="file" name="attachment" accept="image/png,image/jpeg,image/jpg,image/webp,image/gif" class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                    <p class="mt-1 text-xs text-slate-400">JPG، PNG، WebP یا GIF — حداکثر ۴ مگابایت</p>
                    @error('attachment')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn-primary">ارسال تیکت</button>
            </div>
        </form>
    </div>

    <!-- لیست تیکت‌ها -->
    <div class="card overflow-hidden">
        <div class="p-5">
            <h3 class="font-bold">تیکت‌های من</h3>
        </div>
        @if($tickets->isEmpty())
            <div class="border-t border-slate-100 p-8 text-center text-sm text-slate-400 dark:border-white/5">هنوز تیکتی ثبت نکرده‌اید.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">موضوع</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">اولویت</th>
                            <th class="table-th">پیام‌ها</th>
                            <th class="table-th">آخرین پاسخ</th>
                            <th class="table-th"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr class="table-row-hover">
                                <td class="table-td font-semibold">{{ $ticket->subject }}</td>
                                <td class="table-td">
                                    @if($ticket->status->value === 'open')
                                        @include('components.badge', ['color' => 'amber', 'slot' => 'در انتظار پاسخ'])
                                    @elseif($ticket->status->value === 'answered')
                                        @include('components.badge', ['color' => 'sky', 'slot' => 'پاسخ داده شد'])
                                    @else
                                        @include('components.badge', ['color' => 'slate', 'slot' => 'بسته شده'])
                                    @endif
                                </td>
                                <td class="table-td text-xs">{{ $ticket->priority->label() }}</td>
                                <td class="table-td text-xs">{{ fa($ticket->messages_count) }}</td>
                                <td class="table-td text-xs">{{ $ticket->last_reply_at ? fa_date($ticket->last_reply_at) : '—' }}</td>
                                <td class="table-td"><a href="{{ route('panel.tickets.show', $ticket) }}" class="btn-ghost !px-3 !py-1.5 text-xs">مشاهده</a></td>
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
