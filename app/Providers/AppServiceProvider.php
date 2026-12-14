<?php

namespace App\Providers;

use App\Support\Persian;
use App\Settings\SiteSettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureRateLimiting();

        // تنظیمات سایت در همه ویوها در دسترس باشد
        View::share('settings', $this->app->make(SiteSettings::class));
    }

    private function configureRateLimiting(): void
    {
        // درخواست کد OTP: حداکثر ۳ بار در دقیقه به ازای هر IP و شماره
        RateLimiter::for('otp-request', function (Request $request) {
            $mobile = Persian::normalizeMobile((string) $request->input('mobile', ''));

            return [
                Limit::perMinute(3)->by('ip:'.$request->ip()),
                Limit::perMinute(2)->by('mobile:'.$mobile),
                Limit::perDay(20)->by('mobile-day:'.$mobile),
            ];
        });

        // بررسی کد OTP: حداکثر ۱۰ تلاش در دقیقه
        RateLimiter::for('otp-verify', function (Request $request) {
            $mobile = Persian::normalizeMobile((string) $request->session()->get('otp_mobile', ''));
            $mobile = $mobile !== '' ? $mobile : $request->ip();

            return [
                Limit::perMinute(10)->by('verify:'.$mobile),
            ];
        });

        // ثبت نظر روی دوره: حداکثر ۵ نظر در دقیقه به ازای هر کاربر
        RateLimiter::for('comments', function (Request $request) {
            return [
                Limit::perMinute(5)->by('comment:'.($request->user()?->id ?? $request->ip())),
            ];
        });
    }
}
