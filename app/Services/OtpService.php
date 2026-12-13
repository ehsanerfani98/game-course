<?php

namespace App\Services;

use App\Services\Sms\IppanelService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * سرویس کد یکبار مصرف (OTP) با ذخیره‌سازی کش و محدودیت تلاش
 */
class OtpService
{
    public function __construct(private readonly IppanelService $sms) {}

    private function codeKey(string $mobile): string
    {
        return "otp:code:{$mobile}";
    }

    private function attemptsKey(string $mobile): string
    {
        return "otp:attempts:{$mobile}";
    }

    private function cooldownKey(string $mobile): string
    {
        return "otp:cooldown:{$mobile}";
    }

    /** درخواست ارسال کد - برمی‌گرداند [ok, message, dev_code] */
    public function request(string $mobile): array
    {
        if (Cache::has($this->cooldownKey($mobile))) {
            $seconds = Cache::get($this->cooldownKey($mobile));
            $seconds = is_numeric($seconds) ? (int) $seconds : 0;
            $seconds = max(1, (int) ceil(($seconds - microtime(true))));

            return [
                'ok' => false,
                'message' => "برای درخواست مجدد کد، {$seconds} ثانیه صبر کنید.",
                'dev_code' => null,
            ];
        }

        $code = (string) random_int(100000, 999999);
        $expireMinutes = max(1, (int) config('services.otp.expire_minutes', 5));
        $resendSeconds = max(30, (int) config('services.otp.resend_seconds', 60));

        Cache::put($this->codeKey($mobile), $code, now()->addMinutes($expireMinutes));
        Cache::put($this->attemptsKey($mobile), 0, now()->addMinutes($expireMinutes));
        Cache::put($this->cooldownKey($mobile), microtime(true) + $resendSeconds, now()->addSeconds($resendSeconds));

        $sent = $this->send($mobile, $code);

        if (! $sent) {
            Cache::forget($this->codeKey($mobile));
            Cache::forget($this->attemptsKey($mobile));
            Cache::forget($this->cooldownKey($mobile));

            return [
                'ok' => false,
                'message' => 'ارسال پیامک با خطا مواجه شد. لطفاً بعداً تلاش کنید.',
                'dev_code' => null,
            ];
        }

        // در درایور دمو، کد برای نمایش در صفحه بازگردانده می‌شود
        $devCode = config('services.sms.driver') === 'log' ? $code : null;

        return [
            'ok' => true,
            'message' => 'کد تایید پیامک شد.',
            'dev_code' => $devCode,
        ];
    }

    /** بررسی صحت کد */
    public function verify(string $mobile, string $code): bool
    {
        $stored = Cache::get($this->codeKey($mobile));

        if (! $stored) {
            return false;
        }

        $attempts = (int) Cache::get($this->attemptsKey($mobile), 0);

        if ($attempts >= 5) {
            Cache::forget($this->codeKey($mobile));
            Cache::forget($this->attemptsKey($mobile));

            return false;
        }

        if (! hash_equals((string) $stored, $code)) {
            Cache::put($this->attemptsKey($mobile), $attempts + 1, now()->addMinutes(10));

            return false;
        }

        Cache::forget($this->codeKey($mobile));
        Cache::forget($this->attemptsKey($mobile));
        Cache::forget($this->cooldownKey($mobile));

        return true;
    }

    private function send(string $mobile, string $code): bool
    {
        return match (config('services.sms.driver')) {
            'ippanel' => $this->sms->sendPattern(
                $mobile,
                config('services.ippanel.otp_pattern_code', ''),
                ['code' => $code]
            ),
            default => $this->logDriver($mobile, $code),
        };
    }

    private function logDriver(string $mobile, string $code): bool
    {
        Log::info("[OTP DEMO] کد تایید {$mobile}: {$code}");

        return true;
    }
}
