@php
    $map = [
        'emerald' => 'bg-emerald-500/10 text-emerald-600 border-emerald-500/30 dark:text-emerald-400',
        'rose' => 'bg-rose-500/10 text-rose-600 border-rose-500/30 dark:text-rose-400',
        'amber' => 'bg-amber-500/10 text-amber-600 border-amber-500/30 dark:text-amber-400',
        'sky' => 'bg-accent-500/10 text-accent-600 border-accent-500/30 dark:text-accent-400',
        'violet' => 'bg-primary-500/10 text-primary-600 border-primary-500/30 dark:text-primary-400',
        'slate' => 'bg-slate-500/10 text-slate-600 border-slate-500/30 dark:text-slate-400',
    ];
@endphp
<span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-xs font-semibold {{ $map[$color ?? 'slate'] ?? $map['slate'] }}">
    {{ $slot }}
</span>
