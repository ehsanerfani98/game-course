<?php

namespace App\Services\Sms;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * کلاینت IPPanel Edge API
 *
 * مستندات: https://ippanelcom.github.io/Edge-Document/
 * Base URL: https://edge.ippanel.com/v1
 * ارسال با الگو (Pattern): POST /api/send
 */
class IppanelService
{
    private string $baseUrl = 'https://edge.ippanel.com/v1';

    /**
     * ارسال پیامک با الگو (Pattern)
     *
     * @param  string  $recipient  شماره گیرنده با فرمت E.164 مثل +989121234567
     * @param  string  $patternCode  کد الگوی ثبت‌شده در پنل ippanel
     * @param  array<string, string>  $params  متغیرهای الگو
     */
    public function sendPattern(string $recipient, string $patternCode, array $params, ?string $sender = null): bool
    {
        $apiKey = config('services.ippanel.api_key');
        $sender ??= config('services.ippanel.sender');

        if (! $apiKey || ! $sender || ! $patternCode) {
            Log::warning('IPPanel configuration is incomplete; pattern SMS skipped.', [
                'recipient' => $recipient,
            ]);

            return false;
        }

        try {
            $response = Http::asJson()
                ->timeout(15)
                ->withHeaders([
                    'Authorization' => $apiKey,
                ])
                ->post($this->baseUrl.'/api/send', [
                    'sending_type' => 'pattern',
                    'from_number' => $sender,
                    'code' => $patternCode,
                    'recipients' => [$recipient],
                    'params' => $params,
                ]);

            $body = $response->json() ?? [];

            if ($response->successful() && (($body['meta']['status'] ?? false) === true)) {
                return true;
            }

            Log::error('IPPanel pattern SMS failed.', [
                'recipient' => $recipient,
                'status' => $response->status(),
                'response' => $body,
            ]);

            return false;
        } catch (\Throwable $e) {
            Log::error('IPPanel pattern SMS exception: '.$e->getMessage(), [
                'recipient' => $recipient,
            ]);

            return false;
        }
    }

    /** اطلاع‌رسانی فعال‌سازی دسترسی به کاربر (اختیاری - فقط با تعریف الگو) */
    public function notifyAccessGranted(string $recipient, string $userName, string $courseTitle): bool
    {
        $patternCode = config('services.ippanel.notify_pattern_code');

        if (! $patternCode) {
            return false;
        }

        return $this->sendPattern($recipient, $patternCode, [
            'name' => $userName,
            'course' => $courseTitle,
        ]);
    }
}
