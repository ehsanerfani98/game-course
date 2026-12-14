@extends('layouts.public')

@section('title', 'بلاگ آموزشی')

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-white/5">
        <div class="grid-bg absolute inset-0"></div>
        <div class="absolute -top-16 right-1/4 h-56 w-56 rounded-full bg-primary-500/20 blur-3xl"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-12">
            <div class="mb-6 flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="transition hover:text-primary-500">خانه</a>
                <span>/</span>
                <span class="text-slate-600 dark:text-slate-300">بلاگ</span>
            </div>
            <h1 class="text-3xl font-bold md:text-4xl">بلاگ آموزشی</h1>
            <p class="mt-3 max-w-2xl text-sm leading-8 text-slate-500 dark:text-slate-400">
                مقالات، ترفندها و آموزش‌های رایگان بازی‌سازی — از موتور Unity و Godot تا طراحی و صداگذاری.
            </p>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10">
        @if($posts->isEmpty())
            @include('components.empty-state', [
                'title' => 'هنوز مقاله‌ای منتشر نشده است',
                'description' => 'به‌زودی اولین مقالات آموزشی اینجا قرار می‌گیرند.',
            ])
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($posts as $post)
                    <article class="card group flex flex-col overflow-hidden transition hover:shadow-lg">
                        <a href="{{ route('blog.show', $post) }}" class="relative block h-44 overflow-hidden {{ $post->cover_path ? '' : 'grid-bg' }}">
                            @if($post->cover_path)
                                <img src="{{ asset('uploads/'.$post->cover_path) }}" alt="{{ $post->title }}" class="h-full w-full object-fill transition duration-500 group-hover:scale-105">
                            @else
                                <span class="flex h-full w-full items-center justify-center text-primary-300">
                                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>
                                </span>
                            @endif
                        </a>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-2 flex items-center gap-2 text-xs text-slate-400">
                                <span>{{ $post->displayDate() }}</span>
                                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                                <span>{{ fa($post->views) }} بازدید</span>
                            </div>
                            <h2 class="mb-2 text-base font-bold leading-7 text-slate-800 transition group-hover:text-primary-600 dark:text-slate-100 dark:group-hover:text-primary-300">
                                <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                            </h2>
                            <p class="mb-4 flex-1 text-xs leading-6 text-slate-500 dark:text-slate-400">
                                {{ $post->subtitle ?: \Illuminate\Support\Str::limit(strip_tags($post->excerpt ?: $post->body ?: ''), 110) }}
                            </p>
                            <a href="{{ route('blog.show', $post) }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary-600 hover:underline dark:text-primary-300">
                                ادامه مطلب
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @include('partials.pager', ['paginator' => $posts])
        @endif
    </section>
@endsection
