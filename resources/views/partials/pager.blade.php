@if($paginator->hasPages())
    <nav class="mt-8 flex items-center justify-center gap-3" aria-label="صفحه‌بندی">
        @if($paginator->onFirstPage())
            <span class="rounded-xl border border-slate-200/70 px-4 py-2 text-sm text-slate-400 dark:border-white/10 dark:text-slate-600">قبلی</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="rounded-xl border border-slate-200/70 px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-primary-400 hover:text-primary-600 dark:border-white/10 dark:text-slate-300 dark:hover:text-primary-300">قبلی</a>
        @endif

        <span class="text-sm text-slate-500 dark:text-slate-400">
            صفحه {{ fa($paginator->currentPage()) }} از {{ fa($paginator->lastPage()) }}
        </span>

        @if($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="rounded-xl border border-slate-200/70 px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-primary-400 hover:text-primary-600 dark:border-white/10 dark:text-slate-300 dark:hover:text-primary-300">بعدی</a>
        @else
            <span class="rounded-xl border border-slate-200/70 px-4 py-2 text-sm text-slate-400 dark:border-white/10 dark:text-slate-600">بعدی</span>
        @endif
    </nav>
@endif
