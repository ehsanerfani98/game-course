<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class SiteSettings extends Settings
{
    public string $site_name = 'بازی‌فایل آکادمی';
    public string $site_tagline = 'مسیر شما از صفر تا ساخت بازی';
    public string $about_text = '';
    public string $contact_email = 'support@example.com';
    public string $contact_phone = '';
    public string $card_number = '';
    public string $card_holder = '';
    public string $payment_instructions = '';
    public int $default_permission_days = 30;
    public int $default_max_downloads = 10;
    public int $download_link_ttl_minutes = 15;
    public int $otp_expire_minutes = 5;
    public int $otp_resend_seconds = 60;

    // تم پیش‌فرض سایت (light | dark | system)
    public string $default_theme = 'light';

    // محتوای صفحه اصلی
    public string $home_hero_title = 'از صفر تا {ساخت بازی} واقعی';
    public string $home_hero_subtitle = '';
    public ?string $home_hero_image = null;
    public string $home_features_title = '';
    public string $home_feature_1_title = '';
    public string $home_feature_1_text = '';
    public string $home_feature_2_title = '';
    public string $home_feature_2_text = '';
    public string $home_feature_3_title = '';
    public string $home_feature_3_text = '';
    public string $home_feature_4_title = '';
    public string $home_feature_4_text = '';
    public string $home_steps_title = '';
    public string $home_steps_subtitle = '';
    public string $home_step_1_title = '';
    public string $home_step_1_text = '';
    public string $home_step_2_title = '';
    public string $home_step_2_text = '';
    public string $home_step_3_title = '';
    public string $home_step_3_text = '';
    public string $home_step_4_title = '';
    public string $home_step_4_text = '';
    public string $home_cta_title = '';
    public string $home_cta_text = '';

    // محتوای صفحه درباره ما
    public string $about_title = '';

    public static function group(): string
    {
        return 'site';
    }

    /** ویژگی‌های صفحه اصلی به‌صورت آرایه (با مقادیر پیش‌فرض در صورت خالی بودن) */
    public function homeFeatures(): array
    {
        $defaults = [
            ['title' => 'فایل‌های کامل دوره', 'text' => 'ویدیوها، سورس‌کدها و فایل‌های پروژه به‌صورت کامل و دانلودی در اختیارتان قرار می‌گیرد.'],
            ['title' => 'لینک دانلود امن', 'text' => 'هر لینک دانلود امضاشده و موقت است؛ با تنظیم دقیق سهمیه و تاریخ انقضا.'],
            ['title' => 'پشتیبانی تیکتی', 'text' => 'سوالات و مشکلات را داخل پنل کاربری به‌صورت تیکت مطرح کنید و پاسخ سریع بگیرید.'],
            ['title' => 'فعال‌سازی شفاف', 'text' => 'پرداخت کارت به کارت، ثبت درخواست و تأیید ادمین؛ فرایندی ساده و بدون واسطه.'],
        ];

        $out = [];

        for ($i = 1; $i <= 4; $i++) {
            $out[] = [
                'title' => trim($this->{"home_feature_{$i}_title"}) !== '' ? $this->{"home_feature_{$i}_title"} : $defaults[$i - 1]['title'],
                'text' => trim($this->{"home_feature_{$i}_text"}) !== '' ? $this->{"home_feature_{$i}_text"} : $defaults[$i - 1]['text'],
            ];
        }

        return $out;
    }

    /** مراحل خرید به‌صورت آرایه (با مقادیر پیش‌فرض در صورت خالی بودن) */
    public function homeSteps(): array
    {
        $defaults = [
            ['title' => 'انتخاب دوره', 'text' => 'از میان دوره‌ها، دوره مناسب خود را انتخاب کنید.'],
            ['title' => 'واریز کارت به کارت', 'text' => 'مبلغ دوره را به شماره کارت اعلام‌شده واریز کنید.'],
            ['title' => 'ثبت درخواست', 'text' => 'فرم درخواست دسترسی را با شماره پیگیری واریز و تصویر رسید ثبت کنید.'],
            ['title' => 'تأیید و دانلود', 'text' => 'پس از تأیید ادمین، فایل‌ها را با لینک امن دانلود کنید.'],
        ];

        $out = [];

        for ($i = 1; $i <= 4; $i++) {
            $out[] = [
                'title' => trim($this->{"home_step_{$i}_title"}) !== '' ? $this->{"home_step_{$i}_title"} : $defaults[$i - 1]['title'],
                'text' => trim($this->{"home_step_{$i}_text"}) !== '' ? $this->{"home_step_{$i}_text"} : $defaults[$i - 1]['text'],
            ];
        }

        return $out;
    }
}
