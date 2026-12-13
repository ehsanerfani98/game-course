@extends('layouts.public')

@section('title', 'دوره‌ها')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-white/5">
        <div class="grid-bg absolute inset-0"></div>
        <div class="relative mx-auto max-w-7xl px-4 py-12 text-center">
            <h1 class="text-3xl font-bold md:text-4xl">دوره‌های <span class="text-gradient">بازی‌سازی</span></h1>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-slate-500 dark:text-slate-400">
                تمام دوره‌ها با فایل‌های کامل و پشتیبانی همراه هستند؛ دسترسی پس از تأیید پرداخت فعال می‌شود.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10">
        @if($courses->isEmpty())
            @include('components.empty-state', ['title' => 'دوره‌ای یافت نشد', 'description' => 'به‌زودی دوره‌های جدید اضافه می‌شوند.'])
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($courses as $course)
                    @include('components.course-card', ['course' => $course, 'filesCount' => $course->files_count])
                @endforeach
            </div>

            @include('partials.pager', ['paginator' => $courses])
        @endif
    </section>
@endsection
