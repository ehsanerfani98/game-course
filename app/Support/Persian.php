<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Morilog\Jalali\Jalalian;

class Persian
{
    /** تاریخ شمسی با ارقام فارسی */
    public static function jDate(?CarbonInterface $date, string $format = 'Y/m/d'): string
    {
        if (! $date) {
            return '—';
        }

        return self::digits(Jalalian::fromDateTime($date)->format($format));
    }

    /** تاریخ و ساعت شمسی */
    public static function jDateTime(?CarbonInterface $date): string
    {
        return self::jDate($date, 'Y/m/d H:i');
    }

    /** تعداد روز باقیمانده تا تاریخ مشخص (منفی یعنی گذشته) */
    public static function daysLeft(?CarbonInterface $date): ?int
    {
        if (! $date) {
            return null;
        }

        $from = now()->startOfDay();
        $to = $date->copy()->startOfDay();
        $days = (int) $from->floatDiffInDays($to, true);

        return $to->lt($from) ? -$days : $days;
    }

    /** تبدیل ارقام انگلیسی به فارسی */
    public static function digits(mixed $value): string
    {
        return strtr((string) $value, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴', '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }

    /** قیمت به تومان با ارقام فارسی */
    public static function money(mixed $amount): string
    {
        if ((int) $amount <= 0) {
            return 'رایگان';
        }

        return self::digits(number_format((int) $amount)) . ' تومان';
    }

    /** محاسبه قیمت نهایی بر اساس درصد تخفیف */
    public static function finalPrice(int $price, int $percent): int
    {
        if ($percent <= 0 || $price <= 0) {
            return max(0, $price);
        }

        return (int) round($price * (100 - min(100, $percent)) / 100);
    }

    /** حجم فایل قابل خواندن */
    public static function humanSize(?int $bytes): string
    {
        if (! $bytes || $bytes <= 0) {
            return '—';
        }

        $units = ['بایت', 'کیلوبایت', 'مگابایت', 'گیگابایت'];
        $i = (int) floor(log($bytes, 1024));
        $i = min($i, count($units) - 1);

        return self::digits(round($bytes / (1024 ** $i), $i > 0 ? 1 : 0)) . ' ' . $units[$i];
    }

    /** نرمال‌سازی شماره موبایل ایران */
    public static function normalizeMobile(string $mobile): string
    {
        $mobile = strtr($mobile, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9']);
        $mobile = preg_replace('/[\s\-()+]/', '', $mobile);

        if (str_starts_with($mobile, '0098')) {
            $mobile = '0' . substr($mobile, 4);
        } elseif (str_starts_with($mobile, '+98')) {
            $mobile = '0' . substr($mobile, 3);
        } elseif (str_starts_with($mobile, '98') && strlen($mobile) >= 10) {
            $mobile = '0' . substr($mobile, 2);
        } elseif (str_starts_with($mobile, '9') && strlen($mobile) === 10) {
            $mobile = '0' . $mobile;
        }

        return $mobile;
    }

    /** اعتبارسنجی شماره موبایل ایران */
    public static function isValidMobile(string $mobile): bool
    {
        return (bool) preg_match('/^09\d{9}$/', $mobile);
    }

    /** نمایش شماره موبایل با جداکننده */
    public static function prettyMobile(string $mobile): string
    {
        return self::digits($mobile);
    }
}
