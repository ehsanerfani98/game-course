@extends('layouts.panel')

@section('title', 'تنظیمات')
@section('panel_title', 'تنظیمات سایت')

@section('content')
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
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
                        <label class="label-base">عنوان صفحه «درباره ما»</label>
                        <input type="text" name="about_title" class="input-base" value="{{ old('about_title', $settings->about_title) }}" placeholder="مثلاً درباره {بازی‌فایل آکادمی}">
                        <p class="mt-1 text-xs text-slate-400">متن داخل { } به‌صورت هایلایت سبز برند نمایش داده می‌شود.</p>
                    </div>
                    <div>
                        <label class="label-base">متن صفحه «درباره ما»</label>
                        <textarea name="about_text" rows="8" data-editor data-editor-upload="{{ route('admin.media.upload') }}" data-editor-media="{{ route('admin.media.list') }}" class="input-base" placeholder="معرفی کامل سایت...">{{ old('about_text', $settings->about_text) }}</textarea>
                        <p class="mt-1 text-xs text-slate-400">ادیتور متن فعال است؛ تصویر هم می‌توانید از داخل خود ادیتور بارگذاری کنید.</p>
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

            <!-- ظاهر و تم پیش‌فرض -->
            <div class="card p-6">
                <h3 class="mb-5 font-bold">ظاهر سایت</h3>
                <div class="space-y-4">
                    <div>
                        <label class="label-base">تم پیش‌فرض سایت *</label>
                        <select name="default_theme" class="input-base">
                            @foreach(['light' => 'روشن', 'dark' => 'تاریک', 'system' => 'هماهنگ با سیستم کاربر'] as $themeValue => $themeLabel)
                                <option value="{{ $themeValue }}" {{ old('default_theme', $settings->default_theme) === $themeValue ? 'selected' : '' }}>{{ $themeLabel }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs leading-6 text-slate-400">
                            تم پیش‌فرض شامل حالت دارک/لایت است و بازدیدکننده‌ای که قبلاً تم را برای خودش عوض نکرده باشد، این حالت را می‌بیند.
                            کاربران همچنان می‌توانند از دکمه تغییر تم، حالت دلخواه خود را انتخاب کنند.
                        </p>
                    </div>
                    <div class="rounded-xl border border-primary-500/30 bg-primary-500/10 p-4 text-xs leading-6 text-slate-600 dark:text-slate-300">
                        <p><span class="font-bold">راهنما:</span> در متن‌های عنوان صفحه اصلی، بخش داخل { } باکس هایلایت برند می‌گیرد. مثلاً «از صفر تا {ساخت بازی} واقعی».</p>
                    </div>
                </div>
            </div>

            <!-- محتوای صفحه اصلی -->
            <div class="card p-6 lg:col-span-2">
                <h3 class="mb-5 font-bold">محتوای صفحه اصلی</h3>

                <!-- هیرو -->
                <div class="mb-6 rounded-xl border border-slate-200 p-4 dark:border-white/10">
                    <h4 class="mb-4 text-sm font-bold">بخش هیرو (بالای صفحه)</h4>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="label-base">عنوان اصلی</label>
                            <input type="text" name="home_hero_title" class="input-base" value="{{ old('home_hero_title', $settings->home_hero_title) }}">
                        </div>
                        <div class="md:col-span-2">
                            <label class="label-base">زیرعنوان</label>
                            <textarea name="home_hero_subtitle" rows="2" class="input-base">{{ old('home_hero_subtitle', $settings->home_hero_subtitle) }}</textarea>
                        </div>
                        <div>
                            <label class="label-base">تصویر کنار هدر</label>
                            @if($settings->home_hero_image)
                                <div class="mb-2 flex items-center gap-3">
                                    <img src="{{ asset('uploads/'.$settings->home_hero_image) }}" alt="تصویر فعلی" class="h-20 w-32 rounded-lg border border-slate-200 object-cover dark:border-white/10">
                                    <label class="flex items-center gap-2 text-xs text-rose-500">
                                        <input type="checkbox" name="remove_home_hero_image" value="1" class="h-4 w-4 rounded border-slate-300 text-danger-500 focus:ring-danger-400">
                                        حذف تصویر
                                    </label>
                                </div>
                            @endif
                            <input type="file" name="home_hero_image" accept="image/png,image/jpeg,image/jpg,image/webp" class="input-base !py-2 file:ml-3 file:rounded-lg file:border-0 file:bg-primary-500/10 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-primary-600">
                            <p class="mt-1 text-xs text-slate-400">JPG/PNG/WebP — حداکثر ۴ مگابایت؛ با جایگزینی، تصویر قبلی از هاست حذف می‌شود.</p>
                            @error('home_hero_image')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <!-- ویژگی‌ها -->
                <div class="mb-6 rounded-xl border border-slate-200 p-4 dark:border-white/10">
                    <h4 class="mb-4 text-sm font-bold">بخش «چرا ما» (۴ کارت ویژگی)</h4>
                    <div class="mb-4">
                        <label class="label-base">عنوان این بخش</label>
                        <input type="text" name="home_features_title" class="input-base" value="{{ old('home_features_title', $settings->home_features_title) }}" placeholder="مثلاً چرا {بازی‌فایل آکادمی}؟">
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        @for($i = 1; $i <= 4; $i++)
                            <div class="rounded-lg bg-slate-50 p-3 dark:bg-white/5">
                                <div class="mb-2 text-xs font-bold text-slate-500 dark:text-slate-400">کارت {{ fa($i) }}</div>
                                <input type="text" name="home_feature_{{ $i }}_title" class="input-base mb-2" placeholder="عنوان" value="{{ old('home_feature_'.$i.'_title', $settings->{'home_feature_'.$i.'_title'}) }}">
                                <textarea name="home_feature_{{ $i }}_text" rows="2" class="input-base" placeholder="توضیح">{{ old('home_feature_'.$i.'_text', $settings->{'home_feature_'.$i.'_text'}) }}</textarea>
                            </div>
                        @endfor
                    </div>
                    <p class="mt-2 text-xs text-slate-400">فیلدهای خالی از مقادیر پیش‌فرض استفاده می‌کنند.</p>
                </div>

                <!-- مراحل -->
                <div class="mb-6 rounded-xl border border-slate-200 p-4 dark:border-white/10">
                    <h4 class="mb-4 text-sm font-bold">بخش «مراحل دریافت دوره» (۴ مرحله)</h4>
                    <div class="mb-4 grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="label-base">عنوان این بخش</label>
                            <input type="text" name="home_steps_title" class="input-base" value="{{ old('home_steps_title', $settings->home_steps_title) }}" placeholder="مثلاً فرایند {دریافت دوره}">
                        </div>
                        <div>
                            <label class="label-base">زیرعنوان این بخش</label>
                            <input type="text" name="home_steps_subtitle" class="input-base" value="{{ old('home_steps_subtitle', $settings->home_steps_subtitle) }}">
                        </div>
                    </div>
                    <div class="grid gap-4 md:grid-cols-2">
                        @for($i = 1; $i <= 4; $i++)
                            <div class="rounded-lg bg-slate-50 p-3 dark:bg-white/5">
                                <div class="mb-2 text-xs font-bold text-slate-500 dark:text-slate-400">مرحله {{ fa($i) }}</div>
                                <input type="text" name="home_step_{{ $i }}_title" class="input-base mb-2" placeholder="عنوان مرحله" value="{{ old('home_step_'.$i.'_title', $settings->{'home_step_'.$i.'_title'}) }}">
                                <textarea name="home_step_{{ $i }}_text" rows="2" class="input-base" placeholder="توضیح مرحله">{{ old('home_step_'.$i.'_text', $settings->{'home_step_'.$i.'_text'}) }}</textarea>
                            </div>
                        @endfor
                    </div>
                </div>

                <!-- CTA -->
                <div class="rounded-xl border border-slate-200 p-4 dark:border-white/10">
                    <h4 class="mb-4 text-sm font-bold">بخش پایانی (دعوت به اقدام)</h4>
                    <div class="grid gap-4 md:grid-cols-2">
                        <div>
                            <label class="label-base">عنوان</label>
                            <input type="text" name="home_cta_title" class="input-base" value="{{ old('home_cta_title', $settings->home_cta_title) }}">
                        </div>
                        <div>
                            <label class="label-base">متن</label>
                            <input type="text" name="home_cta_text" class="input-base" value="{{ old('home_cta_text', $settings->home_cta_text) }}">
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
                        <p class="mt-1 text-xs text-slate-400">صفر = نامحدود — توجه: سقف دانلود برای «هر لینک دانلود (هر فایل)» جداگانه اعمال می‌شود.</p>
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
