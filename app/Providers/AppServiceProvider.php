<?php

namespace App\Providers;

use App\Settings\SiteSettings;
use App\Support\Persian;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $this->configureRateLimiting();

        $settings = $this->app->make(SiteSettings::class);

        // تنظیمات سایت در همه ویوها در دسترس باشد
        View::share('settings', $settings);

        // همگام‌سازی تنظیمات پیش‌فرض سئو و فید با تنظیمات داینامیک سایت
        $this->syncSeoConfig($settings);
    }

    private function syncSeoConfig(SiteSettings $settings): void
    {
        try {
            $siteName = trim((string) $settings->site_name);
            if ($siteName !== '') {
                Config::set('seo.site_name', $siteName);
                Config::set('seo.title.suffix', " — {$siteName}");
                Config::set('seo.author.fallback', $siteName);
                Config::set('feed.feeds.blog.title', "مقالات {$siteName}");
                Config::set('feed.feeds.courses.title', "دوره‌های {$siteName}");
            }

            $tagline = trim((string) ($settings->site_tagline ?: $settings->home_hero_subtitle));
            if ($tagline !== '') {
                Config::set('seo.description.fallback', $tagline);
            }

            if ($settings->home_hero_image) {
                Config::set('seo.image.fallback', 'uploads/'.ltrim($settings->home_hero_image, '/'));
            }
        } catch (\Throwable) {
            // هنگام اجرای migration اولیه ممکن است جدول settings هنوز ساخته نشده باشد
        }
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

        // ارسال تیکت و پاسخ تیکت: حداکثر ۱۰ درخواست در دقیقه
        RateLimiter::for('tickets', function (Request $request) {
            return [
                Limit::perMinute(10)->by('ticket:'.($request->user()?->id ?? $request->ip())),
            ];
        });

        // ثبت درخواست دسترسی به دوره: حداکثر ۶ درخواست در دقیقه
        RateLimiter::for('access-requests', function (Request $request) {
            return [
                Limit::perMinute(6)->by('access-req:'.($request->user()?->id ?? $request->ip())),
            ];
        });

        // صدور لینک دانلود: حداکثر ۲۰ درخواست در دقیقه
        RateLimiter::for('download-links', function (Request $request) {
            return [
                Limit::perMinute(20)->by('dl-link:'.($request->user()?->id ?? $request->ip())),
            ];
        });
    }
}
