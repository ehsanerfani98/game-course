{{-- یک پیام تیکت (مشترک بین پنل کاربر و مدیریت) --}}
<div class="flex {{ $message->is_staff ? 'justify-start' : 'justify-end' }}">
    <div class="max-w-[85%] md:max-w-[70%]">
        <div class="mb-1 flex items-center gap-2 text-xs text-slate-400 {{ $message->is_staff ? '' : 'justify-end' }}">
            @if(isset($showStaffName) && $showStaffName)
                <span class="font-semibold {{ $message->is_staff ? 'text-accent-500 dark:text-accent-300' : 'text-primary-500 dark:text-primary-300' }}">
                    {{ $message->is_staff ? 'پشتیبانی ('.$message->user->displayName().')' : $message->user->displayName() }}
                </span>
            @else
                <span class="font-semibold {{ $message->is_staff ? 'text-accent-500 dark:text-accent-300' : 'text-primary-500 dark:text-primary-300' }}">
                    {{ $message->is_staff ? 'پشتیبانی' : $message->user->displayName() }}
                </span>
            @endif
            <span>{{ fa_datetime($message->created_at) }}</span>
        </div>
        <div class="rounded-2xl rounded-tl-sm border p-4 text-sm leading-7 {{ $message->is_staff
            ? 'border-accent-500/30 bg-accent-500/10 text-slate-700 dark:text-slate-200'
            : 'border-primary-500/30 bg-primary-500/10 text-slate-700 dark:text-slate-200' }}">
            {{ $message->body }}
            @if($message->attachment_path)
                <a href="{{ route('tickets.attachment', $message) }}" target="_blank" rel="noopener">
                    <img src="{{ route('tickets.attachment', $message) }}" alt="پیوست تیکت"
                         class="mt-3 max-h-72 w-auto max-w-full cursor-zoom-in rounded-xl border border-white/20 object-fill">
                </a>
            @endif
        </div>
    </div>
</div>
