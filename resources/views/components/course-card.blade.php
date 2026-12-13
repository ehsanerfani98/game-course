@php($hue = ($course->id * 47) % 360)
<a href="{{ route('courses.show', $course) }}"
   class="card group overflow-hidden transition duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-primary-500/10">
    <div class="relative h-44 overflow-hidden {{ $course->cover_path ? '' : 'grid-bg' }}">
        @if($course->cover_path)
            <img src="{{ asset('uploads/'.$course->cover_path) }}" alt="{{ $course->title }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        @else
            <div class="absolute inset-0 bg-gradient-to-bl from-primary-600 via-primary-500 to-accent-500 opacity-90 transition duration-500 group-hover:scale-105"></div>
            <svg class="absolute -bottom-4 -left-4 h-32 w-32 text-white/15 transition duration-500 group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12h4m-2-2v4m7-3h.01M17 13h.01M7.7 5h8.6c2.9 0 5.3 2.3 5.7 5.2l.5 3.7c.3 2.2-1.4 4.1-3.6 4.1-1 0-2-.5-2.7-1.3l-.9-1.2a2.5 2.5 0 0 0-4-.2l-.9 1.1a3.5 3.5 0 0 1-2.7 1.3c-2.2 0-3.9-1.9-3.6-4.1l.5-3.7C4.7 7.3 7 5 9.9 5H7.7Z" transform="translate(-1.3 -0.5)"/></svg>
        @endif
        <span class="absolute right-3 top-3 rounded-full border border-white/30 bg-black/30 px-2.5 py-1 text-xs font-semibold text-white backdrop-blur-sm">
            {{ $course->level->label() }}
        </span>
        @if(isset($filesCount))
            <span class="absolute bottom-3 left-3 rounded-full border border-white/30 bg-black/30 px-2.5 py-1 text-xs font-medium text-white backdrop-blur-sm">
                {{ fa($filesCount) }} فایل
            </span>
        @endif
    </div>
    <div class="p-5">
        <h3 class="mb-1 font-bold text-slate-800 transition group-hover:text-primary-600 dark:text-slate-100 dark:group-hover:text-primary-300">{{ $course->title }}</h3>
        <p class="mb-4 line-clamp-2 min-h-[2.6rem] text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $course->subtitle ?: $course->title }}</p>
        <div class="flex items-center justify-between">
            @if($course->hasDiscount())
                <div class="flex flex-col items-start gap-0.5">
                    <span class="text-xs text-slate-400 line-through">{{ money($course->price) }}</span>
                    <span class="text-sm font-bold text-primary-600 dark:text-primary-300">{{ money($course->finalPrice()) }}</span>
                </div>
                <span class="inline-flex items-center gap-1 rounded-lg bg-danger-500/10 px-2 py-1 text-xs font-bold text-danger-600 dark:text-red-400">٪{{ fa($course->discount_percent) }} تخفیف</span>
            @else
                <span class="text-sm font-bold text-primary-600 dark:text-primary-300">{{ money($course->price) }}</span>
                <span class="inline-flex items-center gap-1 text-xs font-medium text-slate-400 transition group-hover:text-primary-500">
                    مشاهده دوره
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0 7-7m-7 7h18"/></svg>
                </span>
            @endif
        </div>
    </div>
</a>
