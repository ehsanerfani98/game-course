@extends('layouts.panel')

@section('title', 'بلاگ')
@section('panel_title', 'مدیریت بلاگ')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-500 dark:text-slate-400">مدیریت مقالات بلاگ آموزشی</p>
        <a href="{{ route('admin.blog.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
            مقاله جدید
        </a>
    </div>

    <div class="mb-4 flex flex-wrap items-center gap-2">
        <form method="GET" class="flex flex-1 flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="جستجوی عنوان..." class="input-base max-w-xs">
            <select name="status" class="input-base max-w-[180px]">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>همه وضعیت‌ها</option>
                <option value="published" {{ $status === 'published' ? 'selected' : '' }}>منتشر شده</option>
                <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>پیش‌نویس</option>
            </select>
            <button type="submit" class="btn-ghost">فیلتر</button>
        </form>
    </div>

    <div class="card overflow-hidden">
        @if($posts->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">هنوز مقاله‌ای ثبت نشده است.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">مقاله</th>
                            <th class="table-th">نویسنده</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">تاریخ انتشار</th>
                            <th class="table-th">بازدید</th>
                            <th class="table-th">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                            <tr class="table-row-hover">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        @if($post->cover_path)
                                            <img src="{{ asset('uploads/'.$post->cover_path) }}" alt="" class="h-10 w-16 shrink-0 rounded-lg border border-slate-200 object-fill dark:border-white/10">
                                        @else
                                            <span class="grid-bg flex h-10 w-16 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-300 dark:border-white/10">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">{{ $post->title }}</div>
                                            <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ $post->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-td text-xs">{{ $post->author?->displayName() ?? '—' }}</td>
                                <td class="table-td">
                                    @if($post->status->value === 'published')
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'منتشر شده'])
                                    @else
                                        @include('components.badge', ['color' => 'slate', 'slot' => 'پیش‌نویس'])
                                    @endif
                                </td>
                                <td class="table-td text-xs">{{ $post->published_at ? fa_date($post->published_at) : '—' }}</td>
                                <td class="table-td text-sm">{{ fa($post->views) }}</td>
                                <td class="table-td">
                                    <div class="flex flex-wrap gap-2">
                                        @if($post->status->value === 'published')
                                            <a href="{{ route('blog.show', $post) }}" target="_blank" class="btn-ghost !px-3 !py-1.5 text-xs">مشاهده</a>
                                        @endif
                                        <form method="POST" action="{{ route('admin.blog.toggle', $post) }}">
                                            @csrf
                                            <button type="submit" class="btn-ghost !px-3 !py-1.5 text-xs">{{ $post->status->value === 'published' ? 'بازگردانی به پیش‌نویس' : 'انتشار' }}</button>
                                        </form>
                                        <a href="{{ route('admin.blog.edit', $post) }}" class="btn-ghost !px-3 !py-1.5 text-xs">ویرایش</a>
                                        <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" data-confirm="مقاله «{{ $post->title }}» حذف شود؟">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-5 pb-5">
                @include('partials.pager', ['paginator' => $posts])
            </div>
        @endif
    </div>
@endsection
