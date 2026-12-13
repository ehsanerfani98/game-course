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

if (! function_exists('jdate')) {
    /** تاریخ شمسی با ارقام فارسی */
    function jdate(?CarbonInterface $date, string $format = 'Y/m/d'): string
    {
        return Persian::jDate($date, $format);
    }
}

if (! function_exists('jdatetime')) {
    /** تاریخ و ساعت شمسی با ارقام فارسی */
    function jdatetime(?CarbonInterface $date): string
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
