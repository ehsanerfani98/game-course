@extends('layouts.public')

@section('title', 'دسترسی غیرمجاز')

@section('content')
    <section class="relative flex min-h-[75vh] items-center justify-center overflow-hidden px-4 py-16">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute top-1/4 right-1/3 h-56 w-56 rounded-full bg-rose-500/15 blur-3xl"></div>

        <div class="card relative w-full max-w-md p-8 text-center">
            <span class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-rose-500/15 text-rose-500">
                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-7-9h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm3 1V5a4 4 0 1 1 8 0v2"/></svg>
            </span>
            <h1 class="mb-2 text-xl font-bold">دسترسی دانلود غیرمجاز</h1>
            <p class="text-sm leading-7 text-slate-500 dark:text-slate-400">{{ $reason ?? 'شما مجوز دانلود این فایل را ندارید.' }}</p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('panel.courses.index') }}" class="btn-primary">دوره‌های من</a>
                <a href="{{ route('panel.tickets.index') }}" class="btn-ghost">تماس با پشتیبانی</a>
            </div>
        </div>
    </section>
@endsection
