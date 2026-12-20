@extends('layouts.panel')

@section('title', 'نظرات من')
@section('panel_title', 'نظرات من')

@section('content')
    <div class="mb-4">
        <p class="text-sm text-slate-500 dark:text-slate-400">
            نظرهایی که در صفحه دوره‌ها ثبت کرده‌اید. نظرها پس از تأیید مدیریت نمایش داده می‌شوند.
        </p>
    </div>

    @if($comments->isEmpty())
        <div class="card p-8 text-center text-sm text-slate-400">هنوز نظری ثبت نکرده‌اید.</div>
    @else
        <div class="space-y-4">
            @foreach($comments as $comment)
                <div class="card p-5">
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                        <div class="text-xs text-slate-400">
                            روی دوره <a href="{{ route('courses.show', $comment->course) }}" class="font-bold text-primary-600 hover:underline dark:text-primary-300">{{ $comment->course->title }}</a>
                            • {{ fa_datetime($comment->created_at) }}
                        </div>
                        @include('components.badge', ['color' => $comment->status->color(), 'slot' => $comment->status->label()])
                    </div>

                    @if($comment->parent)
                        <div class="mb-3 rounded-xl border-s-2 border-slate-300 bg-slate-50 p-3 text-xs leading-6 text-slate-500 dark:border-white/20 dark:bg-white/5 dark:text-slate-400">
                            <span class="font-bold">در پاسخ به {{ $comment->parent->user->displayName() }}:</span> {{ Str::limit($comment->parent->body, 140) }}
                        </div>
                    @endif

                    <p class="whitespace-pre-line text-sm leading-7 text-slate-700 dark:text-slate-300">{{ $comment->body }}</p>

                    {{-- پاسخ مدیریت (در صورت وجود) --}}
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

                    @if($comment->canBeDeletedBy(auth()->user()))
                        <div class="mt-4">
                            <form method="POST" action="{{ route('panel.comments.destroy') }}" data-confirm="این نظر حذف شود؟">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="comment_id" value="{{ $comment->id }}">
                                <button type="submit" class="btn-danger">حذف</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            @include('partials.pager', ['paginator' => $comments])
        </div>
    @endif
@endsection
