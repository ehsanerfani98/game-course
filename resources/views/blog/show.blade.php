@extends('layouts.public')

@section('title', $post->title)
@section('seo')
    {!! seo()->for($post) !!}
@endsection

@section('content')
    <section class="relative overflow-hidden border-b border-slate-200/70 dark:border-white/5">
        <div class="grid-bg absolute inset-0"></div>

        <div class="relative mx-auto max-w-7xl px-4 py-12">
            <div class="mb-6 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('home') }}" class="transition hover:text-primary-500">خانه</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="transition hover:text-primary-500">بلاگ</a>
                <span>/</span>
                <span class="line-clamp-1 text-slate-600 dark:text-slate-300">{{ $post->title }}</span>
            </div>

            <h1 class="max-w-3xl text-3xl font-bold leading-snug md:text-4xl">{{ $post->title }}</h1>
            @if($post->subtitle)
                <p class="mt-3 max-w-2xl text-sm leading-8 text-slate-500 dark:text-slate-400">{{ $post->subtitle }}</p>
            @endif

            <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-2 text-xs text-slate-400">
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-11.7 13a8 8 0 0 1 15.4 0"/></svg>
                    {{ $post->author?->displayName() ?? $settings->site_name }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4m8-4v4M3 9h18M5 5h14a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2Z"/></svg>
                    {{ $post->displayDate() }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                    {{ fa($post->views) }} بازدید
                </span>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-7xl px-4 py-10">
        <div class="grid gap-8 lg:grid-cols-3">
            <article class="min-w-0 lg:col-span-2">
                @if($post->cover_path)
                    <img src="{{ asset('uploads/'.$post->cover_path) }}" alt="{{ $post->title }}" class="mb-8 w-full rounded-2xl border border-slate-200 object-fill shadow-lg dark:border-white/10">
                @endif

                @if($post->excerpt)
                    <div class="mb-6 rounded-2xl border border-primary-500/30 bg-primary-500/5 p-5 text-sm leading-8 text-slate-600 dark:text-slate-300">
                        {{ $post->excerpt }}
                    </div>
                @endif

                @if($post->body && str_contains($post->body, '<'))
                    <div class="rich-text">{!! \App\Support\HtmlSanitizer::clean($post->body) !!}</div>
                @else
                    <div class="rich-text whitespace-pre-line">{{ $post->body ?: 'متن مقاله به‌زودی تکمیل می‌شود.' }}</div>
                @endif
            </article>

            <aside class="space-y-6">
                <div class="card p-6">
                    <h3 class="mb-4 font-bold">مقالات اخیر</h3>
                    @if($recent->isEmpty())
                        <p class="text-xs text-slate-400">مقاله دیگری وجود ندارد.</p>
                    @else
                        <ul class="space-y-3">
                            @foreach($recent as $recentPost)
                                <li>
                                    <a href="{{ route('blog.show', $recentPost) }}" class="group flex items-start gap-3">
                                        @if($recentPost->cover_path)
                                            <img src="{{ asset('uploads/'.$recentPost->cover_path) }}" alt="" class="h-12 w-16 shrink-0 rounded-lg border border-slate-200 object-fill dark:border-white/10">
                                        @else
                                            <span class="grid-bg flex h-12 w-16 shrink-0 items-center justify-center rounded-lg border border-slate-200 text-slate-300 dark:border-white/10">
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M17 3a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5L17 3Z"/></svg>
                                            </span>
                                        @endif
                                        <span class="min-w-0">
                                            <span class="line-clamp-2 text-xs font-semibold leading-5 text-slate-700 transition group-hover:text-primary-600 dark:text-slate-200 dark:group-hover:text-primary-300">{{ $recentPost->title }}</span>
                                            <span class="mt-1 block text-[10px] text-slate-400">{{ $recentPost->displayDate() }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <div class="card bg-gradient-to-bl from-primary-600 to-primary-500 p-6 text-white neon-glow">
                    <h3 class="mb-2 font-bold">آموزش‌های پروژه‌محور</h3>
                    <p class="mb-4 text-xs leading-6 text-white/85">دوره‌های بازی‌سازی با فایل‌های کامل، سورس‌کد و پشتیبانی واقعی.</p>
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center gap-1 rounded-xl bg-white px-4 py-2 text-xs font-bold text-primary-700 transition hover:bg-primary-50">
                        مشاهده دوره‌ها
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                    </a>
                </div>
            </aside>
        </div>
    </section>
@endsection
