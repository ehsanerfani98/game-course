<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Settings\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function edit(SiteSettings $settings): View
    {
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request, SiteSettings $settings): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['nullable', 'string', 'max:200'],
            'about_text' => ['nullable', 'string', 'max:60000'],
            'about_title' => ['nullable', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:191'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'card_number' => ['nullable', 'string', 'max:30'],
            'card_holder' => ['nullable', 'string', 'max:100'],
            'payment_instructions' => ['nullable', 'string', 'max:2000'],
            'default_permission_days' => ['required', 'integer', 'min:0', 'max:3650'],
            'default_max_downloads' => ['required', 'integer', 'min:0', 'max:9999'],
            'download_link_ttl_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'otp_expire_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'otp_resend_seconds' => ['required', 'integer', 'min:30', 'max:600'],

            'default_theme' => ['required', 'in:light,dark,system'],

            'home_hero_title' => ['nullable', 'string', 'max:200'],
            'home_hero_subtitle' => ['nullable', 'string', 'max:400'],
            'home_hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_home_hero_image' => ['nullable', 'boolean'],

            'home_features_title' => ['nullable', 'string', 'max:150'],
            'home_feature_1_title' => ['nullable', 'string', 'max:100'],
            'home_feature_1_text' => ['nullable', 'string', 'max:500'],
            'home_feature_2_title' => ['nullable', 'string', 'max:100'],
            'home_feature_2_text' => ['nullable', 'string', 'max:500'],
            'home_feature_3_title' => ['nullable', 'string', 'max:100'],
            'home_feature_3_text' => ['nullable', 'string', 'max:500'],
            'home_feature_4_title' => ['nullable', 'string', 'max:100'],
            'home_feature_4_text' => ['nullable', 'string', 'max:500'],

            'home_steps_title' => ['nullable', 'string', 'max:150'],
            'home_steps_subtitle' => ['nullable', 'string', 'max:300'],
            'home_step_1_title' => ['nullable', 'string', 'max:100'],
            'home_step_1_text' => ['nullable', 'string', 'max:500'],
            'home_step_2_title' => ['nullable', 'string', 'max:100'],
            'home_step_2_text' => ['nullable', 'string', 'max:500'],
            'home_step_3_title' => ['nullable', 'string', 'max:100'],
            'home_step_3_text' => ['nullable', 'string', 'max:500'],
            'home_step_4_title' => ['nullable', 'string', 'max:100'],
            'home_step_4_text' => ['nullable', 'string', 'max:500'],

            'home_cta_title' => ['nullable', 'string', 'max:150'],
            'home_cta_text' => ['nullable', 'string', 'max:500'],
        ], [
            'site_name.required' => 'نام سایت الزامی است.',
            '*.required' => 'این فیلد الزامی است.',
            'home_hero_image.image' => 'تصویر هیرو باید تصویر باشد.',
            'home_hero_image.mimes' => 'تصویر هیرو باید از نوع JPG، PNG یا WebP باشد.',
            'home_hero_image.max' => 'حجم تصویر هیرو حداکثر ۴ مگابایت است.',
        ]);

        // فیلدهای خالی بعد از ConvertEmptyStringsToNull به null تبدیل می‌شوند؛ چون
        // پراپرتی‌های تنظیمات از نوع string غیرقابل‌نال هستند، قبل از fill به '' تبدیل می‌کنیم
        // تا خطای «Cannot assign null to property ... of type string» رخ ندهد.
        $data = array_map(static fn ($value) => $value === null ? '' : $value, $data);

        // حذف تصویر هیرو در صورت درخواست مدیر
        if ($request->boolean('remove_home_hero_image') && $settings->home_hero_image) {
            Storage::disk('public')->delete($settings->home_hero_image);
            $settings->home_hero_image = null;
        }

        // جایگزینی تصویر هیرو (فایل قبلی از هاست حذف می‌شود)
        if ($request->hasFile('home_hero_image')) {
            if ($settings->home_hero_image) {
                Storage::disk('public')->delete($settings->home_hero_image);
            }

            $settings->home_hero_image = $request->file('home_hero_image')->store('site', 'public');
        }

        unset($data['home_hero_image'], $data['remove_home_hero_image']);

        $this->ensureSettingsRowsExist($settings);

        $settings->fill($data)->save();

        return back()->with('status', 'تنظیمات با موفقیت ذخیره شد.');
    }

    /**
     * اسپتی ستینگ‌ها اجازه ذخیره نمی‌دهد اگر سطری در جدول settings برای یک پراپرتی
     * وجود نداشته باشد (مثلاً نصب تازه یا پراپرتی جدید اضافه‌شده به کلاس). اینجا
     * سطرهای جاافتاده با مقدار پیش‌فرض کلاس ساخته می‌شوند تا ذخیره همیشه کار کند.
     */
    private function ensureSettingsRowsExist(SiteSettings $settings): void
    {
        $repository = $settings->getRepository();
        $group = SiteSettings::group();

        $created = false;

        foreach ($settings->settingsConfig()->getReflectedProperties() as $name => $reflection) {
            if (! $repository->checkIfPropertyExists($group, $name)) {
                $repository->createProperty($group, $name, $reflection->getDefaultValue());
                $created = true;
            }
        }

        if ($created) {
            // بارگذاری مجدد تا همه پراپرتی‌ها از دیتابیس خوانده شوند
            $settings->refresh();
        }
    }
}
