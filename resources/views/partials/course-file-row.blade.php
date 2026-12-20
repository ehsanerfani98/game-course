{{-- یک ردیف فایل در صفحه عمومی دوره --}}
<li class="flex items-center gap-3 py-3">
    <span class="flex h-9 w-9 mr-3 shrink-0 items-center justify-center rounded-xl {{ $file->type->value === 'video' ? 'bg-accent-500/10 text-accent-500 dark:text-accent-300' : ($file->type->value === 'source' ? 'bg-primary-500/10 text-primary-500 dark:text-primary-300' : 'bg-slate-500/10 text-slate-500 dark:text-slate-300') }}">
        <svg class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
            @if($file->type->value === 'video')
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.6V8.4L15.5 12 12 15.6Z"/>
            @else
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7l5 5v11a2 2 0 0 1-2 2Zm-2-16v4h4"/>
            @endif
        </svg>
    </span>
    <div class="min-w-0 flex-1">
        <div class="truncate text-sm font-semibold">{{ $file->title }}</div>
        <div class="mt-0.5 text-xs text-slate-400">{{ $file->type->label() }} @if($file->size_bytes) • {{ human_size($file->size_bytes) }} @endif</div>
    </div>
    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-slate-500/10 text-slate-400 ml-3" title="نیازمند دسترسی">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-7-9h14a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1Zm3 1V5a4 4 0 1 1 8 0v2"/></svg>
    </span>
</li>
