<?php

namespace App\Console\Commands;

use App\Http\Controllers\SeoController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class GenerateSitemap extends Command
{
    protected $signature = 'seo:sitemap {--write : Write static public/sitemap.xml file in addition to refreshing cache}';

    protected $description = 'بازسازی کش نقشه سایت (sitemap.xml) و در صورت نیاز ذخیره فایل استاتیک';

    public function handle(): int
    {
        Cache::forget('seo.sitemap.xml');
        $xml = SeoController::buildSitemapXml();
        Cache::put('seo.sitemap.xml', $xml, now()->addHours(6));

        if ($this->option('write')) {
            file_put_contents(public_path('sitemap.xml'), $xml);
            $this->info('فایل public/sitemap.xml با موفقیت تولید شد.');
        } else {
            $this->info('کش نقشه سایت با موفقیت بازسازی شد.');
        }

        return self::SUCCESS;
    }
}
