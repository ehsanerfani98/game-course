@extends('layouts.panel')

@section('title', 'تنظیمات')
@section('panel_title', 'تنظیمات سایت')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="grid gap-6 lg:grid-cols-2">

            <!-- عمومی -->
            <div class="card p-6">
                <h3 class="mb-5 font-bold">عمومی</h3>
                <div class="space-y-4">
                    <div>
                        <label class="label-base">نام سایت *</label>
                        <input type="text" name="site_name" required class="input-base" value="{{ old('site_name', $settings->site_name) }}">
                    </div>
                    <div>
                        <label class="label-base">شعار سایت</label>
                        <input type="text" name="site_tagline" class="input-base" value="{{ old('site_tagline', $settings->site_tagline) }}">
                    </div>
                    <div>
                        <label class="label-base">متن صفحه «درباره ما»</label>
                        <textarea name="about_text" rows="6" class="input-base">{{ old('about_text', $settings->about_text) }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label-base">ایمیل پشتیبانی</label>
                            <input type="email" name="contact_email" dir="ltr" class="input-base" value="{{ old('contact_email', $settings->contact_email) }}">
                        </div>
                        <div>
                            <label class="label-base">شماره تماس</label>
                            <input type="text" name="contact_phone" dir="ltr" class="input-base" value="{{ old('contact_phone', $settings->contact_phone) }}">
                        </div>
                    </div>
                </div>
            </div>

            <!-- پرداخت کارت به کارت -->
            <div class="card p-6">
                <h3 class="mb-5 font-bold">پرداخت کارت به کارت</h3>
                <div class="space-y-4">
                    <div>
                        <label class="label-base">شماره کارت</label>
                        <input type="text" name="card_number" dir="ltr" class="input-base" placeholder="6037-xxxx-xxxx-xxxx" value="{{ old('card_number', $settings->card_number) }}">
                    </div>
                    <div>
                        <label class="label-base">نام صاحب کارت</label>
                        <input type="text" name="card_holder" class="input-base" value="{{ old('card_holder', $settings->card_holder) }}">
                    </div>
                    <div>
                        <label class="label-base">راهنمای پرداخت (نمایش در فرم خرید)</label>
                        <textarea name="payment_instructions" rows="4" class="input-base" placeholder="مثلاً: پس از واریز، حتماً شماره پیگیری را در فرم درخواست وارد کنید...">{{ old('payment_instructions', $settings->payment_instructions) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- پیش‌فرض‌های مجوز دانلود -->
            <div class="card p-6">
                <h3 class="mb-5 font-bold">پیش‌فرض‌های مجوز دانلود</h3>
                <div class="space-y-4">
                    <div>
                        <label class="label-base">مدت اعتبار پیش‌فرض مجوز (روز) *</label>
                        <input type="number" name="default_permission_days" required min="0" max="3650" class="input-base" value="{{ old('default_permission_days', $settings->default_permission_days) }}">
                        <p class="mt-1 text-xs text-slate-400">در صدور مجوزها به‌عنوان مقدار پیش‌فرض قرار می‌گیرد. صفر = بدون انقضا</p>
                    </div>
                    <div>
                        <label class="label-base">سقف دانلود پیش‌فرض *</label>
                        <input type="number" name="default_max_downloads" required min="0" max="9999" class="input-base" value="{{ old('default_max_downloads', $settings->default_max_downloads) }}">
                        <p class="mt-1 text-xs text-slate-400">صفر = نامحدود</p>
                    </div>
                    <div>
                        <label class="label-base">انقضای لینک دانلود (دقیقه) *</label>
                        <input type="number" name="download_link_ttl_minutes" required min="1" max="1440" class="input-base" value="{{ old('download_link_ttl_minutes', $settings->download_link_ttl_minutes) }}">
                        <p class="mt-1 text-xs text-slate-400">لینک‌های دانلود امضاشده پس از این مدت منقضی می‌شوند.</p>
                    </div>
                </div>
            </div>

            <!-- پیامک -->
            <div class="card p-6">
                <h3 class="mb-5 font-bold">پیامک و کد تایید</h3>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="label-base">انقضای کد تایید (دقیقه) *</label>
                            <input type="number" name="otp_expire_minutes" required min="1" max="60" class="input-base" value="{{ old('otp_expire_minutes', $settings->otp_expire_minutes) }}">
                        </div>
                        <div>
                            <label class="label-base">فاصله ارسال مجدد (ثانیه) *</label>
                            <input type="number" name="otp_resend_seconds" required min="30" max="600" class="input-base" value="{{ old('otp_resend_seconds', $settings->otp_resend_seconds) }}">
                        </div>
                    </div>
                    <div class="rounded-xl border border-primary-500/30 bg-primary-500/10 p-4 text-xs leading-6 text-slate-600 dark:text-slate-300">
                        <p><span class="font-bold">درایور پیامک فعال:</span> {{ config('services.sms.driver') === 'ippanel' ? 'IPPanel (پیامک واقعی)' : 'حالت دمو (کد در صفحه ورود نمایش داده می‌شود)' }}</p>
                        <p class="mt-1"><span class="font-bold">الگوی OTP:</span> {{ config('services.ippanel.otp_pattern_code') ? 'تنظیم شده ✓' : 'تنظیم نشده' }} — <span class="font-bold">الگوی اطلاع‌رسانی:</span> {{ config('services.ippanel.notify_pattern_code') ? 'تنظیم شده ✓' : 'تنظیم نشده' }}</p>
                        <p class="mt-2 text-slate-400">کلید API و شماره فرستنده از طریق فایل .env تنظیم می‌شوند (IPPANEL_API_KEY و IPPANEL_SENDER).</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <button type="submit" class="btn-primary">ذخیره تنظیمات</button>
        </div>
    </form>
@endsection
