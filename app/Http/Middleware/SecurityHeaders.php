<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * افزودن هدرهای امنیتی و سیاست غیرفعال‌سازی کامل مجوزهای مرورگر
 * (از جمله جلوگیری از درخواست مجوز access other apps and services / local-network-access).
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        $permissionsPolicy = implode(', ', [
            'local-network-access=()',
            'loopback-network=()',
            'local-network=()',
            'camera=()',
            'microphone=()',
            'geolocation=()',
            'usb=()',
            'serial=()',
            'hid=()',
            'bluetooth=()',
            'payment=()',
            'display-capture=()',
            'autoplay=()',
            'accelerometer=()',
            'gyroscope=()',
            'magnetometer=()',
            'midi=()',
            'publickey-credentials-get=()',
            'screen-wake-lock=()',
            'xr-spatial-tracking=()',
        ]);

        $response->headers->set('Permissions-Policy', $permissionsPolicy);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
