@extends('layouts.panel')

@section('title', 'دوره‌ها')
@section('panel_title', 'مدیریت دوره‌ها')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-slate-500 dark:text-slate-400">مدیریت کامل دوره‌ها و فایل‌های آموزشی</p>
        <a href="{{ route('admin.courses.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14"/></svg>
            دوره جدید
        </a>
    </div>

    <div class="card overflow-hidden">
        @if($courses->isEmpty())
            <div class="p-8 text-center text-sm text-slate-400">هنوز دوره‌ای ساخته نشده است.</div>
        @else
            <div class="overflow-x-auto">
                <table class="table-base">
                    <thead>
                        <tr>
                            <th class="table-th">دوره</th>
                            <th class="table-th">سطح</th>
                            <th class="table-th">وضعیت</th>
                            <th class="table-th">قیمت</th>
                            <th class="table-th">فایل‌ها</th>
                            <th class="table-th">مجوزها</th>
                            <th class="table-th">عملیات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                            <tr class="table-row-hover">
                                 <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        @if($course->cover_path)
                                            <img src="{{ asset('uploads/'.$course->cover_path) }}" alt="" class="h-10 w-16 shrink-0 rounded-lg border border-slate-200 object-fill dark:border-white/10">
                                        @else
                                            <span class="grid-bg flex h-10 w-16 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-300 dark:border-white/10">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">{{ $course->title }}</div>
                                            <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ $course->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                {{-- <td class="table-td">
                                    <div class="font-semibold">{{ $course->title }}</div>
                                    <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ $course->slug }}</div>
                                </td> --}}
                                <td class="table-td text-xs">{{ $course->level->label() }}</td>
                                <td class="table-td">
                                    @if($course->status->value === 'published')
                                        @include('components.badge', ['color' => 'emerald', 'slot' => 'منتشر شده'])
                                    @else
                                        @include('components.badge', ['color' => 'slate', 'slot' => 'پیش‌نویس'])
                                    @endif
                                </td>
                                <td class="table-td text-xs">
                                    @if($course->hasDiscount())
                                        <span class="block text-slate-400 line-through">{{ money($course->price) }}</span>
                                        <span class="font-bold text-primary-600 dark:text-primary-300">{{ money($course->finalPrice()) }}</span>
                                        <span class="text-[10px] text-danger-600 dark:text-red-400">٪{{ fa($course->discount_percent) }} تخفیف</span>
                                    @else
                                        {{ money($course->price) }}
                                    @endif
                                </td>
                                <td class="table-td text-sm">{{ fa($course->files_count) }}</td>
                                <td class="table-td text-sm">{{ fa($course->permissions_count) }}</td>
                                <td class="table-td">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.courses.files', $course) }}" class="btn-ghost !px-3 !py-1.5 text-xs">فایل‌ها</a>
                                        <a href="{{ route('admin.courses.edit', $course) }}" class="btn-ghost !px-3 !py-1.5 text-xs">ویرایش</a>
                                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" data-confirm="دوره «{{ $course->title }}» و همه فایل‌ها و مجوزهای آن حذف شود؟">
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
                @include('partials.pager', ['paginator' => $courses])
            </div>
        @endif
    </div>
@endsection
