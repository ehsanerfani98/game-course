{{-- یک ردیف فایل در پنل کاربر (با سهمیه دانلود همان فایل) --}}
<li class="flex flex-wrap items-center gap-3 px-5 py-4">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $file->type->value === 'video' ? 'bg-accent-500/10 text-accent-500 dark:text-accent-300' : ($file->type->value === 'source' ? 'bg-primary-500/10 text-primary-500 dark:text-primary-300' : 'bg-slate-500/10 text-slate-500 dark:text-slate-300') }}">
        @if($file->type->value === 'video')
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.6V8.4L15.5 12 12 15.6Z"/></svg>
        @elseif($file->type->value === 'source')
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-4 3 4 3m8-6 4 3-4 3m-3-10l-2 14"/></svg>
        @else
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/></svg>
        @endif
    </span>

    <div class="min-w-0 flex-1">
        <div class="text-sm font-semibold">{{ $file->title }}</div>
        <div class="mt-0.5 flex flex-wrap items-center gap-x-2 text-xs text-slate-400">
            <span>{{ $file->type->label() }}</span>
            <span>•</span>
            <span>{{ $file->source->label() }}</span>
            @if($file->size_bytes)<span>•</span><span>{{ human_size($file->size_bytes) }}</span>@endif
            @if($file->downloads_count > 0)<span>•</span><span>{{ fa($file->downloads_count) }} دانلود</span>@endif
        </div>
        @if(isset($permission) && $permission && $permission->isUsable() && $permission->max_downloads)
            @php($remaining = $permission->remainingFor($file))
            <div class="mt-2 flex items-center gap-2">
                <span class="text-[11px] font-medium {{ $remaining === 0 ? 'text-rose-500' : 'text-slate-400' }}">سهمیه این فایل:</span>
                <div class="h-1.5 w-36 overflow-hidden rounded-full bg-slate-200 dark:bg-white/10">
                    <div class="h-full rounded-full {{ $remaining === 0 ? 'bg-rose-500' : 'bg-gradient-to-l from-primary-500 to-accent-400' }}" style="width: {{ min(100, round($permission->usedFor($file) / max(1, $permission->max_downloads) * 100)) }}%"></div>
                </div>
                <span class="text-[11px] font-semibold {{ $remaining === 0 ? 'text-rose-500' : 'text-slate-500 dark:text-slate-400' }}">{{ fa($permission->max_downloads - $remaining) }} از {{ fa($permission->max_downloads) }}</span>
            </div>
        @endif
    </div>

    @if(isset($permission) && $permission && $permission->isUsable())
        @if($permission->hasQuotaFor($file))
            <button data-file-link="{{ route('panel.files.link', $file) }}"
                    class="btn-primary !px-4 !py-2 text-xs">
                دریافت لینک دانلود
            </button>
        @else
            <span class="rounded-xl bg-rose-500/10 px-4 py-2 text-xs font-bold text-rose-500">سهمیه این فایل تمام شده</span>
        @endif
    @else
        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-500/10 text-slate-400" title="نیازمند دسترسی">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-7-9h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm3 1V5a4 4 0 1 1 8 0v2"/></svg>
        </span>
    @endif
</li>
