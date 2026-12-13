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

    public static function group(): string
    {
        return 'site';
    }
}
