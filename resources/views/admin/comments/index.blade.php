@extends('layouts.panel')

@section('title', 'نظرات دوره‌ها')
@section('panel_title', 'مدیریت نظرات دوره‌ها')

@section('content')
    <div class="mb-4 flex flex-wrap items-center gap-2">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.comments.index') }}"
               class="btn-ghost !px-3 !py-1.5 text-xs {{ $status === 'all' ? '!border-primary-500 !text-primary-600 dark:!text-primary-300' : '' }}">
                همه ({{ fa($counts['all']) }})
            </a>
            <a href="{{ route('admin.comments.index', ['status' => 'pending']) }}"
               class="btn-ghost !px-3 !py-1.5 text-xs {{ $status === 'pending' ? '!border-amber-500 !text-amber-600 dark:!text-amber-300' : '' }}">
                در انتظار تأیید ({{ fa($counts['pending']) }})
            </a>
            <a href="{{ route('admin.comments.index', ['status' => 'approved']) }}"
               class="btn-ghost !px-3 !py-1.5 text-xs {{ $status === 'approved' ? '!border-emerald-500 !text-emerald-600 dark:!text-emerald-300' : '' }}">
                تأیید شده ({{ fa($counts['approved']) }})
            </a>
            <a href="{{ route('admin.comments.index', ['status' => 'rejected']) }}"
               class="btn-ghost !px-3 !py-1.5 text-xs {{ $status === 'rejected' ? '!border-rose-500 !text-rose-600 dark:!text-rose-300' : '' }}">
                رد شده ({{ fa($counts['rejected']) }})
            </a>
        </div>
        <form method="GET" class="mr-auto flex items-center gap-2">
            @if($status !== 'all')<input type="hidden" name="status" value="{{ $status }}">@endif
            <input type="text" name="q" value="{{ $q }}" placeholder="جستجو در متن نظرات..." class="input-base max-w-xs">
            <button type="submit" class="btn-ghost">جستجو</button>
        </form>
    </div>

    @if($comments->isEmpty())
        <div class="card p-8 text-center text-sm text-slate-400">نظری با این فیلترها وجود ندارد.</div>
    @else
        <div class="space-y-4">
            @foreach($comments as $comment)
                <div class="card p-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-primary-500/10 text-xs font-bold text-primary-600 dark:text-primary-300">
                                {{ mb_substr($comment->user->displayName(), 0, 1) }}
                            </span>
                            <div>
                                <div class="text-sm font-semibold">{{ $comment->user->displayName() }}</div>
                                <div class="text-[11px] text-slate-400">روی دوره «{{ $comment->course->title }}» • {{ fa_datetime($comment->created_at) }}</div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            @include('components.badge', ['color' => $comment->status->color(), 'slot' => $comment->status->label()])
                        </div>
                    </div>

                    @if($comment->parent)
                        <div class="mb-3 rounded-xl border-s-2 border-slate-300 bg-slate-50 p-3 text-xs leading-6 text-slate-500 dark:border-white/20 dark:bg-white/5 dark:text-slate-400">
                            <span class="font-bold">در پاسخ به {{ $comment->parent->user->displayName() }}:</span> {{ Str::limit($comment->parent->body, 140) }}
                        </div>
                    @endif

                    <p class="whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>

                    {{-- پاسخ‌های ثبت‌شده --}}
                    @if($comment->replies->isNotEmpty())
                        <div class="mt-3 space-y-2 border-t border-dashed border-slate-200 pt-3 dark:border-white/10">
                            @foreach($comment->replies as $reply)
                                <div class="rounded-xl bg-primary-500/5 p-3 text-xs leading-6">
                                    <div class="mb-1 flex items-center gap-2 text-[11px] font-bold text-primary-600 dark:text-primary-300">
                                        {{ $reply->user->displayName() }}
                                        @if($reply->user->isAdmin())
                                            <span class="rounded-full bg-primary-500/15 px-2 py-0.5 text-[10px]">پاسخ مدیریت</span>
                                        @endif
                                        <span class="font-normal text-slate-400">{{ fa_datetime($reply->created_at) }}</span>
                                    </div>
                                    <div class="text-slate-600 dark:text-slate-300">{{ $reply->body }}</div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        @if($comment->status->value !== 'approved')
                            <form method="POST" action="{{ route('admin.comments.approve') }}">
                                @csrf
                                <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                <button type="submit" class="btn-primary !px-3 !py-1.5 text-xs">تأیید و انتشار</button>
                            </form>
                        @endif
                        @if($comment->status->value !== 'rejected')
                            <form method="POST" action="{{ route('admin.comments.reject') }}">
                                @csrf
                                <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">رد</button>
                            </form>
                        @endif
                        <button type="button" data-modal-open="reply-modal-{{ $comment->id }}" class="btn-ghost !px-3 !py-1.5 text-xs">پاسخ</button>
                        <form method="POST" action="{{ route('admin.comments.destroy') }}" data-confirm="این نظر برای همیشه حذف شود؟">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                            <button type="submit" class="btn-danger">حذف</button>
                        </form>
                    </div>

                    {{-- مودال پاسخ --}}
                    <div id="reply-modal-{{ $comment->id }}" data-modal-panel class="fixed inset-0 z-[70] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
                        <div class="card relative w-full max-w-lg p-6">
                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="font-bold">پاسخ به نظر {{ $comment->user->displayName() }}</h3>
                                <button data-modal-close class="flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-500/10 hover:text-rose-500">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                                </button>
                            </div>
                            <div class="mb-4 rounded-xl bg-slate-50 p-3 text-xs leading-6 text-slate-500 dark:bg-white/5 dark:text-slate-400">
                                {{ Str::limit($comment->body, 200) }}
                            </div>
                            <form method="POST" action="{{ route('admin.comments.reply') }}">
                                @csrf
                                <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                <textarea name="body" rows="4" required class="input-base" placeholder="پاسخ شما (پس از ثبت، خودکار منتشر می‌شود)..."></textarea>
                                @error('body')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                                <div class="mt-4 flex gap-2">
                                    <button type="submit" class="btn-primary">ثبت پاسخ</button>
                                    <button type="button" data-modal-close class="btn-ghost">انصراف</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            @include('partials.pager', ['paginator' => $comments])
        </div>
    @endif
@endsection
