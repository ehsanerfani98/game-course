{{-- فیلد انتخاب تصویر از رسانه‌ها (مدیا پیکر)
   پارامترها:
   $name  : نام hidden input
   $value : مسیر فعلی تصویر (نسبت به uploads)
   خروجی تکیک روی «انتخاب از رسانه‌ها»: پنل رسانه باز می‌شود و پس از انتخاب،
   مقدار hidden input و پیش‌نمایش به‌روزرسانی می‌شود. دکمه «حذف تصویر» مقدار را خالی می‌کند.
--}}
<div data-media-field>
    <input type="hidden" name="{{ $name }}" data-media-input value="{{ $value }}">

    <div data-media-preview-wrap class="mb-2 flex items-center gap-3 {{ empty($value) ? 'hidden' : '' }}">
        <img data-media-preview
             @if(!empty($value)) src="/uploads/{{ ltrim($value, '/') }}" @endif
             alt="پیش‌نمایش تصویر"
             class="h-16 w-28 rounded-lg border border-slate-200 object-fill dark:border-white/10">
        <span class="text-xs text-slate-400">برای تغییر، تصویر دیگری از رسانه‌ها انتخاب کنید.</span>
    </div>

    <div class="flex flex-wrap gap-2">
        <button type="button" data-media-picker
                data-media-picker-list="{{ route('admin.media.list', [], false) }}"
                data-media-picker-upload="{{ route('admin.media.upload', [], false) }}"
                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-primary-500/40 bg-primary-500/10 px-3 py-2 text-xs font-semibold text-primary-600 transition hover:bg-primary-500/20 dark:text-primary-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 7.5A1.5 1.5 0 0 1 5 6h4l2-2h6a1.5 1.5 0 0 1 1.5 1.5V18A1.5 1.5 0 0 1 17 19.5H5A1.5 1.5 0 0 1 3.5 18v-10.5Zm4.5 6.5 2.5-3 3.5 4.5 1.5-2 2.5 3.5"/></svg>
            انتخاب از رسانه‌ها
        </button>
        <button type="button" data-media-clear
                class="inline-flex cursor-pointer items-center gap-2 rounded-xl border border-rose-500/40 bg-rose-500/10 px-3 py-2 text-xs font-semibold text-rose-500 transition hover:bg-rose-500/20">
            حذف تصویر
        </button>
    </div>
</div>
