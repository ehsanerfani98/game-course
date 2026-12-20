@extends('layouts.panel')

@section('title', 'دوره‌ها')
@section('panel_title', 'مدیریت دوره‌ها')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <p class="text-sm text-slate-500 dark:text-slate-400">مدیریت کامل دوره‌ها و فایل‌های آموزشی</p>
        <a href="{{ route('admin.courses.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
            </svg>
            دوره جدید
        </a>
    </div>

    <div class="card overflow-hidden">
        @if ($courses->isEmpty())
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
                        @foreach ($courses as $course)
                            <tr class="table-row-hover">
                                <td class="table-td">
                                    <div class="flex items-center gap-3">
                                        @if ($course->cover_path)
                                            <img src="{{ asset('uploads/' . $course->cover_path) }}" alt=""
                                                class="h-10 w-16 shrink-0 rounded-lg border border-slate-200 object-fill dark:border-white/10">
                                        @else
                                            <span
                                                class="flex h-10 w-16 shrink-0 items-center justify-center rounded-lg bg-gradient-to-bl from-primary-600 via-primary-500 to-accent-500 opacity-90 transition duration-500 group-hover:scale-105">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor" stroke-width="1">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6 12h4m-2-2v4m7-3h.01M17 13h.01M7.7 5h8.6c2.9 0 5.3 2.3 5.7 5.2l.5 3.7c.3 2.2-1.4 4.1-3.6 4.1-1 0-2-.5-2.7-1.3l-.9-1.2a2.5 2.5 0 0 0-4-.2l-.9 1.1a3.5 3.5 0 0 1-2.7 1.3c-2.2 0-3.9-1.9-3.6-4.1l.5-3.7C4.7 7.3 7 5 9.9 5H7.7Z"
                                                        transform="translate(-1.3 -0.5)" />
                                                </svg>
                                            </span>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="truncate font-semibold">{{ $course->title }}</div>
                                            <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ $course->slug }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                {{-- <td class="table-td">
                                    <div class="font-semibold">{{ $course->title }}</div>
                                    <div class="mt-0.5 text-xs text-slate-400" dir="ltr">{{ $course->slug }}</div>
                                </td> --}}
                                <td class="table-td text-xs">{{ $course->level->label() }}</td>
                                <td class="table-td">
                                    @if ($course->status->value === 'published')
                                        @include('components.badge', [
                                            'color' => 'emerald',
                                            'slot' => 'منتشر شده',
                                        ])
                                    @else
                                        @include('components.badge', [
                                            'color' => 'slate',
                                            'slot' => 'پیش‌نویس',
                                        ])
                                    @endif
                                </td>
                                <td class="table-td text-xs">
                                    @if ($course->hasDiscount())
                                        <span class="block text-slate-400 line-through">{{ money($course->price) }}</span>
                                        <span
                                            class="font-bold text-primary-600 dark:text-primary-300">{{ money($course->finalPrice()) }}</span>
                                        <span
                                            class="text-[10px] text-danger-600 dark:text-red-400">٪{{ fa($course->discount_percent) }}
                                            تخفیف</span>
                                    @else
                                        {{ money($course->price) }}
                                    @endif
                                </td>
                                <td class="table-td text-sm">{{ fa($course->files_count) }}</td>
                                <td class="table-td text-sm">{{ fa($course->permissions_count) }}</td>
                                <td class="table-td">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.courses.files', $course) }}"
                                            class="btn-ghost !px-3 !py-1.5 text-xs">فایل‌ها</a>
                                        <a href="{{ route('admin.courses.edit', $course) }}"
                                            class="btn-ghost !px-3 !py-1.5 text-xs">ویرایش</a>
                                        <form method="POST" action="{{ route('admin.courses.destroy', $course) }}"
                                            data-confirm="دوره «{{ $course->title }}» و همه فایل‌ها و مجوزهای آن حذف شود؟">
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
