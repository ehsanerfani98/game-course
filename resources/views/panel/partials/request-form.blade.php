{{-- فرم درخواست دسترسی در پنل کاربر --}}
<form method="POST" action="{{ route('panel.courses.request', $course) }}" class="mt-4 grid gap-3 sm:grid-cols-2">
    @csrf
    <div>
        <label class="label-base">شماره پیگیری واریز (اختیاری)</label>
        <input type="text" name="tracking_code" dir="ltr" class="input-base" placeholder="مثلاً 123456789">
    </div>
    <div>
        <label class="label-base">توضیح برای ادمین (اختیاری)</label>
        <input type="text" name="user_note" class="input-base" placeholder="نام واریزکننده...">
    </div>
    <div class="sm:col-span-2">
        <button type="submit" class="btn-primary w-full sm:w-auto">ثبت درخواست فعال‌سازی</button>
        <span class="mr-3 text-xs text-slate-400">شماره کارت: <span dir="ltr" class="font-bold text-slate-600 dark:text-slate-300">{{ $settings->card_number ?: 'از طریق تیکت پیگیری کنید' }}</span></span>
    </div>
</form>
