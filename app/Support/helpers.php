<?php

use App\Support\Persian;
use Carbon\CarbonInterface;

if (! function_exists('fa')) {
    /** تبدیل ارقام انگلیسی به فارسی */
    function fa(mixed $value): string
    {
        return Persian::digits($value);
    }
}

/**
 * نکته مهم: توابع jdate و jdatetime پکیج morilog/jalali با همان نام در autoload
 * «files» کامپوزر زودتر از helpers.php پروژه لود می‌شوند، پس تعریف هم‌نام اینجا
 * هیچ‌وقت اجرا نمی‌شد و خروجی همه تاریخ‌ها رشته خام «Y-m-d H:i:s» می‌شد.
 * برای همین نام‌های یکتای fa_date و fa_datetime تعریف می‌شوند که همیشه
 * تاریخ شمسی تمیز با ارقام فارسی برمی‌گردانند.
 */
if (! function_exists('fa_date')) {
    /** تاریخ شمسی با ارقام فارسی */
    function fa_date(?CarbonInterface $date, string $format = 'Y/m/d'): string
    {
        return Persian::jDate($date, $format);
    }
}

if (! function_exists('fa_datetime')) {
    /** تاریخ و ساعت شمسی با ارقام فارسی */
    function fa_datetime(?CarbonInterface $date): string
    {
        return Persian::jDateTime($date);
    }
}

if (! function_exists('money')) {
    /** قیمت به تومان با ارقام فارسی */
    function money(mixed $amount): string
    {
        return Persian::money($amount);
    }
}

if (! function_exists('final_price')) {
    /** محاسبه قیمت نهایی بر اساس درصد تخفیف */
    function final_price(int $price, int $percent): int
    {
        return Persian::finalPrice($price, $percent);
    }
}

if (! function_exists('highlighted')) {
    /**
     * ایمن‌سازی متن و تبدیل بخش‌های داخل { } به باکس هایلایت برند
     * مثال: «از صفر تا {ساخت بازی} واقعی»
     */
    function highlighted(?string $text, string $default = ''): string
    {
        $text = trim((string) $text) !== '' ? $text : $default;

        $escaped = e($text);

        return (string) preg_replace('/\{([^{}]+)\}/u', '<span class="highlight-box">$1</span>', $escaped);
    }
}

if (! function_exists('human_size')) {
    /** حجم فایل قابل خواندن */
    function human_size(?int $bytes): string
    {
        return Persian::humanSize($bytes);
    }
}

if (! function_exists('pretty_mobile')) {
    /** نمایش شماره موبایل */
    function pretty_mobile(?string $mobile): string
    {
        return Persian::prettyMobile((string) $mobile);
    }
}
