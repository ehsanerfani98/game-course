<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * مهاجرت فایل‌های عمومی از storage/app/public به public/uploads
 *
 * روی هاست‌های اشتراکی که Symbolic Link پشتیبانی نمی‌کنند، دیسک «public» حالا
 * مستقیماً به public/uploads اشاره می‌کند. این دستور فایل‌های قبلی (کاورها و …)
 * را به مسیر جدید منتقل می‌کند تا مسیرهای ذخیره‌شده در دیتابیس بدون تغییر کار کنند.
 */
class MigratePublicUploads extends Command
{
    protected $signature = 'app:migrate-uploads';

    protected $description = 'انتقال فایل‌های عمومی از storage/app/public به public/uploads (بدون نیاز به سیم‌لینک)';

    public function handle(): int
    {
        $oldRoot = storage_path('app/public');

        if (! is_dir($oldRoot)) {
            $this->info('مسیر قدیمی وجود ندارد؛ کاری لازم نیست.');

            return self::SUCCESS;
        }

        $moved = 0;

        foreach (File::allFiles($oldRoot) as $file) {
            $relative = ltrim(str_replace($oldRoot, '', $file->getPathname()), '/\\');

            $target = public_path('uploads/'.$relative);

            if (file_exists($target)) {
                $this->line("- رد شد (از قبل موجود): {$relative}");

                continue;
            }

            $directory = dirname($target);

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            rename($file->getPathname(), $target);
            $moved++;
            $this->line("- منتقل شد: {$relative}");
        }

        $this->info("انتقال انجام شد. تعداد فایل‌های منتقل‌شده: {$moved}");

        return self::SUCCESS;
    }
}
