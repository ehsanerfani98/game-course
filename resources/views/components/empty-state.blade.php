<div class="card flex flex-col items-center justify-center px-6 py-14 text-center">
    <span class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-primary-500/10 text-primary-400 dark:bg-primary-500/15">
        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20.3 13.9 19.7 10c-.3-2.2-2.1-3.9-4.3-3.9H8.6c-2.2 0-4 1.7-4.3 3.9l-.6 3.9c-.2 1.6 1 3.1 2.7 3.1 1.1 0 2.1-.6 2.6-1.6l.3-.6c.4-.8 1.2-1.3 2.1-1.3h1.2c.9 0 1.7.5 2.1 1.3l.3.6c.5 1 1.5 1.6 2.6 1.6 1.7 0 3-1.5 2.7-3.1ZM7.5 10h1.2m-.6-.6v1.2m5.9-1.2h.01m2 1.5h.01"/></svg>
    </span>
    <h3 class="mb-1 font-bold">{{ $title }}</h3>
    <p class="max-w-sm text-sm leading-6 text-slate-500 dark:text-slate-400">{{ $description }}</p>
    @isset($action)
        <div class="mt-5">{!! $action !!}</div>
    @endisset
</div>
