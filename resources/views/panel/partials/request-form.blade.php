{{-- فرم درخواست دسترسی در پنل کاربر --}}
<form method="POST" enctype="multipart/form-data" action="{{ route('panel.courses.request', $course) }}" class="mt-4 grid gap-3 sm:grid-cols-2">
    @csrf
    <div>
        <label class="label-base">شماره پیگیری واریز (اختیاری)</label>
        <input type="text" name="tracking_code" dir="ltr" class="input-base" placeholder="مثلاً 123456789">
    </div>
    <div>
        <label class="label-base">تصویر رسید واریز (JPG یا PNG)</label>
        <input type="file" name="receipt" accept="image/png,image/jpeg,image/jpg" class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
        @error('receipt')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="label-base">توضیح برای ادمین (اختیاری)</label>
        <input type="text" name="user_note" class="input-base" placeholder="نام واریزکننده...">
    </div>
    <div class="flex items-end justify-between gap-3">
        <button type="submit" class="btn-primary w-full sm:w-auto">ثبت درخواست فعال‌سازی</button>
        <span class="text-xs text-slate-400">شماره کارت: <span dir="ltr" class="font-bold text-slate-600 dark:text-slate-300">{{ $settings->card_number ?: 'از طریق تیکت پیگیری کنید' }}</span></span>
    </div>
</form>
