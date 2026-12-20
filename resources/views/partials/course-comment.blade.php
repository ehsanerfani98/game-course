{{-- نمایش یک نظر دوره + پاسخ‌های آن
   $comment: مدل CourseComment (سطح اول) --}}
<li class="flex gap-3">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-primary-500/10 text-sm font-bold text-primary-600 dark:text-primary-300">
        {{ mb_substr($comment->user->displayName(), 0, 1) }}
    </span>
    <div class="min-w-0 flex-1">
        <div class="mb-1.5 flex flex-wrap items-center gap-2">
            <span class="text-sm font-bold text-slate-700 dark:text-slate-200">{{ $comment->user->displayName() }}</span>
            @if($comment->isStaffReply())
                <span class="rounded-full bg-primary-500/15 px-2 py-0.5 text-[10px] font-bold text-primary-600 dark:text-primary-300">پاسخ مدیریت</span>
            @endif
            @if($comment->status->value !== 'approved')
                @include('components.badge', ['color' => $comment->status->color(), 'slot' => $comment->status->label()])
            @endif
            <span class="text-[11px] text-slate-400">{{ fa_datetime($comment->created_at) }}</span>
        </div>

        <div class="rounded-2xl bg-slate-50 px-4 py-3 text-sm leading-7 text-slate-600 dark:bg-white/5 dark:text-slate-300">
            <p class="whitespace-pre-line">{{ $comment->body }}</p>
        </div>

        @auth
            <button type="button" data-comment-reply="{{ $comment->id }}" data-comment-author="{{ $comment->user->displayName() }}"
                    class="mt-2 text-[11px] font-bold text-slate-400 transition hover:text-primary-500">
                پاسخ
            </button>
        @endauth

        {{-- پاسخ‌های تأییدشده (یک سطح) --}}
        @if($comment->replies->isNotEmpty())
            <ul class="mt-3 space-y-3 border-s-2 border-slate-200 pr-4 dark:border-white/10">
                @foreach($comment->replies as $reply)
                    <li class="flex gap-2">
                        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-accent-500/10 text-xs font-bold text-accent-600 dark:text-accent-300">
                            {{ mb_substr($reply->user->displayName(), 0, 1) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="mb-1 flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-slate-700 dark:text-slate-200">{{ $reply->user->displayName() }}</span>
                                @if($reply->isStaffReply())
                                    <span class="rounded-full bg-primary-500/15 px-2 py-0.5 text-[10px] font-bold text-primary-600 dark:text-primary-300">پاسخ مدیریت</span>
                                @endif
                                @if($reply->status->value !== 'approved')
                                    @include('components.badge', ['color' => $reply->status->color(), 'slot' => $reply->status->label()])
                                @endif
                                <span class="text-[11px] text-slate-400">{{ fa_datetime($reply->created_at) }}</span>
                            </div>
                            <div class="rounded-2xl bg-slate-50 px-4 py-2.5 text-xs leading-6 text-slate-600 dark:bg-white/5 dark:text-slate-300">
                                <p class="whitespace-pre-line">{{ $reply->body }}</p>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</li>
