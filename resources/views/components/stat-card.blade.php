<div class="card p-5">
    <div class="flex items-center justify-between">
        <span class="text-sm text-slate-500 dark:text-slate-400">{{ $title }}</span>
        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-500/10 text-primary-500 dark:bg-primary-500/15 dark:text-primary-300">
            {!! $icon !!}
        </span>
    </div>
    <div class="mt-3 text-2xl font-bold tracking-tight">{{ $value }}</div>
    @isset($sub)
        <div class="mt-1 text-xs text-slate-400 dark:text-slate-500">{{ $sub }}</div>
    @endisset
</div>
