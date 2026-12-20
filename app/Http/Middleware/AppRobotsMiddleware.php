<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Spatie\RobotsMiddleware\RobotsMiddleware;

/**
 * کنترل هدر X-Robots-Tag برای جلوگیری از ایندکس شدن بخش‌های خصوصی (ادمین، پنل، ورود و دانلود).
 */
class AppRobotsMiddleware extends RobotsMiddleware
{
    protected function shouldIndex(Request $request): bool|string
    {
        if (
            $request->is('admin')
            || $request->is('admin/*')
            || $request->is('panel')
            || $request->is('panel/*')
            || $request->is('auth/*')
            || $request->is('download/*')
            || $request->is('attachments/*')
        ) {
            return 'none';
        }

        return 'all';
    }
}
