<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Settings\SiteSettings;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
        $heroImageRule = $request->hasFile('home_hero_image')
            ? ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:4096']
            : ['nullable', 'string', 'max:255'];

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
            'home_hero_image' => $heroImageRule,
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
            'home_hero_image.image' => 'تصویر هیرو باید یک فایل تصویری معتبر باشد.',
            'home_hero_image.mimes' => 'فرمت تصویر هیرو باید JPG، PNG، GIF یا WebP باشد.',
            'home_hero_image.string' => 'تصویر هیرو نامعتبر است.',
            'home_hero_image.max' => 'حجم یا مسیر تصویر هیرو بیش از حد مجاز است.',
        ];

        $data = $request->validate($rules, $messages);

        $data = array_map(static fn ($value) => $value === null ? '' : $value, $data);

        // پاک‌سازی HTML متن درباره ما برای جلوگیری از XSS و حذف آدرس‌های localhost
        if (isset($data['about_text']) && is_string($data['about_text'])) {
            $data['about_text'] = HtmlSanitizer::clean($data['about_text']);
        }

        if ($request->boolean('remove_home_hero_image')) {
            $this->deleteLegacyHeroFile($settings->home_hero_image);
            $settings->home_hero_image = null;
        }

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
        Cache::forget('seo.sitemap.xml');

        return back()->with('status', 'تنظیمات با موفقیت ذخیره شد.');
    }

    private function deleteLegacyHeroFile(?string $path): void
    {
        if ($path && ! Media::isLibraryPath($path)) {
            Storage::disk('public')->delete($path);
        }
    }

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
            $settings->refresh();
        }
    }
}
