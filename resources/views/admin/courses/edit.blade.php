@extends('layouts.panel')

@section('title', 'ویرایش دوره')
@section('panel_title', 'ویرایش: '.$course->title)

@section('content')
    <a href="{{ route('admin.courses.index') }}" class="mb-4 inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 transition hover:text-primary-500 dark:text-slate-400">
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
        بازگشت به دوره‌ها
    </a>

    @include('admin.partials.course-form')
@endsection
