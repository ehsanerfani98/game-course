<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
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
        $rules = [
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
            'home_hero_image' => ['nullable'],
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
        ];

        $messages = [
            'site_name.required' => 'نام سایت الزامی است.',
            '*.required' => 'این فیلد الزامی است.',
            'home_hero_image.string' => 'تصویر هیرو نامعتبر است.',
            'home_hero_image.max' => 'مسیر تصویر هیرو بیش از حد طولانی است.',
        ];

        $data = $request->validate($rules, $messages);

        // فیلدهای خالی بعد از ConvertEmptyStringsToNull به null تبدیل می‌شوند؛ چون
        // پراپرتی‌های تنظیمات از نوع string غیرقابل‌نال هستند، قبل از fill به '' تبدیل می‌کنیم
        // تا خطای «Cannot assign null to property ... of type string» رخ ندهد.
        $data = array_map(static fn ($value) => $value === null ? '' : $value, $data);

        // حذف تصویر هیرو در صورت درخواست مدیر (فایل کتابخانه رسانه فقط از بخش رسانه حذف می‌شود)
        if ($request->boolean('remove_home_hero_image')) {
            $this->deleteLegacyHeroFile($settings->home_hero_image);
            $settings->home_hero_image = null;
        }

        // جایگزینی تصویر هیرو: اول فایل آپلودی، سپس تصویر انتخاب‌شده از مدیا پیکر
        // (hidden input خالی یعنی تصویر حذف شده است)
        if ($request->hasFile('home_hero_image')) {
            $this->deleteLegacyHeroFile($settings->home_hero_image);

            $settings->home_hero_image = $request->file('home_hero_image')->store('site', 'public');
        } elseif (($path = $this->resolveMediaImagePath($data['home_hero_image'] ?? null)) !== null) {
            if ($path !== $settings->home_hero_image) {
                $this->deleteLegacyHeroFile($settings->home_hero_image);
            }

            $settings->home_hero_image = $path;
        } elseif ($request->has('home_hero_image')) {
            $this->deleteLegacyHeroFile($settings->home_hero_image);
            $settings->home_hero_image = null;
        }

        unset($data['home_hero_image'], $data['remove_home_hero_image']);

        $this->ensureSettingsRowsExist($settings);

        $settings->fill($data)->save();

        return back()->with('status', 'تنظیمات با موفقیت ذخیره شد.');
    }

    /**
     * حذف فایل تصویر هیرو قدیمی از هاست؛ فایل‌های کتابخانه رسانه فقط از خود بخش رسانه حذف می‌شوند
     */
    private function deleteLegacyHeroFile(?string $path): void
    {
        if ($path && ! Media::isLibraryPath($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * اعتبارسنجی مسیر تصویر هیرو انتخاب‌شده از مدیا پیکر
     * فقط مسیر کتابخانه رسانه یا فایل‌های قدیمی site/ پذیرفته می‌شود.
     */
    private function resolveMediaImagePath(mixed $path): ?string
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return null;
        }

        if (Media::isLibraryPath($path)) {
            return $path;
        }

        if (str_starts_with($path, 'site/') && Storage::disk('public')->exists($path)) {
            return $path;
        }

        return null;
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
