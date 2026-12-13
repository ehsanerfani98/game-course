<?php

namespace Database\Seeders;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\FileSource;
use App\Enums\FileType;
use App\Enums\RequestStatus;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\AccessRequest;
use App\Models\Course;
use App\Models\DownloadLog;
use App\Models\DownloadPermission;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\User;
use App\Settings\SiteSettings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // پاکسازی با ترتیب صحت کلیدهای خارجی
        DownloadLog::query()->delete();
        TicketMessage::query()->delete();
        Ticket::query()->delete();
        AccessRequest::query()->delete();
        DownloadPermission::query()->delete();
        Course::query()->delete();
        User::query()->whereNotNull('id')->delete();

        // کاربر ادمین
        $admin = User::create([
            'name' => 'مدیر سایت',
            'email' => 'admin@example.com',
            'mobile' => '09120000000',
            'role' => UserRole::Admin,
        ]);

        // کاربر نمونه
        $demo = User::create([
            'name' => 'آرش بازی‌ساز',
            'email' => 'demo@example.com',
            'mobile' => '09121111111',
            'role' => UserRole::User,
        ]);

        $user2 = User::create([
            'name' => null,
            'mobile' => '09122222222',
            'role' => UserRole::User,
        ]);

        // تنظیمات سایت
        $settingsValues = [
            'site_name' => 'بازی‌فایل آکادمی',
            'site_tagline' => 'مسیر شما از صفر تا ساخت بازی',
            'about_text' => "بازی‌فایل آکادمی یک آکادمی آنلاین آموزش بازی‌سازی است.\n\nما معتقدیم بهترین راه یادگیری ساخت بازی، ساختن همین حالا و همین امروز است؛ به همین دلیل همه دوره‌های ما پروژه‌محور هستند: در هر دوره یک بازی واقعی از صفر می‌سازید و در پایان، سورس‌کد و فایل‌های کامل پروژه را دانلود می‌کنید.\n\nدسترسی به فایل‌ها پس از تأیید پرداخت فعال می‌شود و لینک‌های دانلود ما امن، موقت و قابل مدیریت هستند.",
            'contact_email' => 'support@gamedl-academy.ir',
            'contact_phone' => '02191002030',
            'card_number' => '6037997512345678',
            'card_holder' => 'شرکت بازی‌فایل آکادمی',
            'payment_instructions' => 'مبلغ دوره را به شماره کارت بالا واریز کنید و سپس فرم درخواست فعال‌سازی را با شماره پیگیری واریز و تصویر رسید ثبت کنید. بررسی معمولاً کمتر از ۲۴ ساعت طول می‌کشد. در صورت نیاز از طریق تیکت پشتیبانی با ما در تماس باشید.',
            'default_permission_days' => 30,
            'default_max_downloads' => 10,
            'download_link_ttl_minutes' => 15,
            'otp_expire_minutes' => 5,
            'otp_resend_seconds' => 60,
            'default_theme' => 'light',
            'home_hero_title' => 'از صفر تا {ساخت بازی} واقعی',
            'home_hero_subtitle' => 'دوره‌های پروژه‌محور با فایل‌های کامل، سورس‌کدها و پشتیبانی واقعی؛ دسترسی پس از تأیید پرداخت، در چند دقیقه فعال می‌شود.',
            'home_hero_image' => null,
            'home_features_title' => '',
            'home_feature_1_title' => '',
            'home_feature_1_text' => '',
            'home_feature_2_title' => '',
            'home_feature_2_text' => '',
            'home_feature_3_title' => '',
            'home_feature_3_text' => '',
            'home_feature_4_title' => '',
            'home_feature_4_text' => '',
            'home_steps_title' => 'فرایند {دریافت دوره}',
            'home_steps_subtitle' => 'در چهار مرحله ساده به دوره دسترسی پیدا کنید',
            'home_step_1_title' => '',
            'home_step_1_text' => '',
            'home_step_2_title' => '',
            'home_step_2_text' => '',
            'home_step_3_title' => '',
            'home_step_3_text' => '',
            'home_step_4_title' => '',
            'home_step_4_text' => '',
            'home_cta_title' => 'آماده‌اید اولین بازی خود را بسازید؟',
            'home_cta_text' => 'همین حالا ثبت‌نام کنید و مسیر حرفه‌ای بازی‌سازی را با پشتیبانی کامل شروع کنید.',
            'about_title' => '',
        ];

        $repository = app(\Spatie\LaravelSettings\SettingsRepositories\SettingsRepository::class);

        foreach ($settingsValues as $name => $value) {
            $repository->createProperty('site', $name, $value);
        }

        // دوره‌ها
        $courses = [
            [
                'title' => 'ساخت بازی دو بعدی با Unity',
                'slug' => 'unity-2d-game-dev',
                'subtitle' => 'از نصب Unity تا انتشار کامل یک بازی پلتفرمر دو بعدی',
                'price' => 1490000,
                'level' => CourseLevel::Beginner,
                'description' => "در این دوره قدم‌به‌قدم یک بازی پلتفرمر کامل دو بعدی با موتور Unity می‌سازیم.\n\nسرفصل‌ها:\n• آشنایی با محیط Unity و سی‌شارپ مخصوص بازی\n• فیزیک، برخوردها و سیستم کنترل کاراکتر\n• طراحی مرحله، دوربین، صدا و افکت‌های پارتیکل\n• سیستم جان، امتیاز و ذخیره‌سازی\n• خروجی نهایی برای ویندوز و اندروید\n\nدر پایان دوره، سورس‌کد کامل پروژه و فایل‌های آموزشی را دانلود می‌کنید.",
            ],
            [
                'title' => 'Unreal Engine 5: بازی سه بعدی رئالیستیک',
                'slug' => 'unreal-engine-5-3d',
                'subtitle' => 'Blueprint، Lumen، Nanite و ساخت یک بازی اکشن سوم شخص',
                'price' => 2490000,
                'level' => CourseLevel::Advanced,
                'description' => "دوره جامع Unreal Engine 5 با تمرکز روی ساخت یک بازی اکشن سوم‌شخص.\n\nسرفصل‌ها:\n• آشنایی با رابط UE5 و پروژه‌سازی\n• Blueprint کامل بدون خط کد\n• سیستم نورپردازی Lumen و متریال با Nanite\n• انیمیشن، AI دشمن و سیستم مبارزه\n• بهینه‌سازی و ساخت بسته نهایی\n\nهمه فایل‌های پروژه، متریال‌ها و سورس Blueprint به‌صورت کامل قابل دانلود هستند.",
            ],
            [
                'title' => 'Godot 4 برای بازی‌سازهای مستقل',
                'slug' => 'godot-4-indie',
                'subtitle' => 'ساخت بازی دو بعدی و سه بعدی با موتور رایگان و متن‌باز Godot',
                'price' => 990000,
                'level' => CourseLevel::Beginner,
                'description' => "Godot 4 موتور متن‌بازی است که با GDScript ساده‌تر از همه شروع می‌شود؛ مناسب اولین بازی شما.\n\nسرفصل‌ها:\n• آشنایی با Scene و Node\n• کنترل کاراکتر و فیزیک\n• رابط کاربری بازی (HUD) و منوها\n• ساخت مرحله، دشمن و سیستم امتیاز\n• انتشار بازی برای همه پلتفرم‌ها\n\nسورس‌کد پروژه‌های هر قسمت جداگانه قابل دانلود است.",
            ],
            [
                'title' => 'مبانی طراحی بازی (Game Design)',
                'slug' => 'game-design-fundamentals',
                'subtitle' => 'طراحی مکانیک، حلقه گیم‌پلی، داستان و پروتوتایپ با کاغذ و قلم',
                'price' => 0,
                'level' => CourseLevel::Intermediate,
                'description' => "قبل از موتور بازی، طراح بازی باید فکر کند!\n\nدر این دوره رایگان:\n• مکانیک، دینامیک و زیبایی‌شناسی (MDA)\n• حلقه گیم‌پلی و منحنی یادگیری\n• طراحی داستان و شخصیت\n• پروتوتایپ‌سازی سریع و تست بازی\n• ساخت مستندات طراحی (GDD)\n\nاین دوره رایگان است؛ فقط کافیست درخواست دسترسی ثبت کنید.",
            ],
        ];

        foreach ($courses as $index => $data) {
            $course = Course::create($data + [
                'status' => CourseStatus::Published,
                'sort' => $index,
                'discount_percent' => $data['slug'] === 'unreal-engine-5-3d' ? 20 : 0,
            ]);

            // فصل‌های نمونه هر دوره
            $chapter1 = $course->chapters()->create(['title' => 'فصل اول: شروع و پایه‌ها', 'sort' => 1]);
            $chapter2 = $course->chapters()->create(['title' => 'فصل دوم: سورس و رفرنس', 'sort' => 2]);

            // فایل‌های نمونه هر دوره
            $demoFiles = [
                ['title' => 'قسمت ۱ - شروع پروژه', 'type' => FileType::Video, 'external' => false],
                ['title' => 'قسمت ۲ - پایه‌های موتور بازی', 'type' => FileType::Video, 'external' => false],
                ['title' => 'سورس‌کد کامل پروژه', 'type' => FileType::Source, 'external' => false],
                ['title' => 'فایل راهنما و رفرنس (لینک خارجی)', 'type' => FileType::Other, 'external' => true],
            ];

            foreach ($demoFiles as $i => $fileData) {
                if ($fileData['external']) {
                    $course->files()->create([
                        'title' => $fileData['title'],
                        'type' => $fileData['type'],
                        'source' => FileSource::External,
                        'external_url' => 'https://docs.unity3d.com/Packages/com.unity.2d.animation@9.0/manual/index.html',
                        'chapter_id' => $i < 2 ? $chapter1->id : $chapter2->id,
                        'sort' => $i,
                    ]);
                } else {
                    $course->files()->create([
                        'title' => $fileData['title'],
                        'type' => $fileData['type'],
                        'source' => FileSource::Local,
                        'file_path' => $this->makeDemoFile($course->id, $fileData['type'], $i),
                        'original_name' => ($fileData['type'] === FileType::Source ? 'source-pack.zip' : 'lesson.zip'),
                        'size_bytes' => null,
                        'chapter_id' => $i < 2 ? $chapter1->id : $chapter2->id,
                        'sort' => $i,
                    ]);
                }
            }
        }

        // اصلاح حجم فایل‌ها پس از ساخت
        foreach (\App\Models\CourseFile::where('source', 'local')->get() as $file) {
            if ($file->file_path && Storage::disk('local')->exists($file->file_path)) {
                $file->update(['size_bytes' => Storage::disk('local')->size($file->file_path)]);
            }
        }

        // مجوز فعال برای کاربر نمونه روی دوره Unity
        $unity = Course::where('slug', 'unity-2d-game-dev')->first();
        DownloadPermission::create([
            'user_id' => $demo->id,
            'course_id' => $unity->id,
            'expires_at' => now()->addDays(27),
            'max_downloads' => 10,
            'used_downloads' => 2,
            'status' => 'active',
            'note' => 'خرید کارت به کارت - تأیید شده',
            'granted_by' => $admin->id,
        ]);

        // شمارش مصرف نمونه به‌تفکیک فایل برای مجوز بالا
        $unity->files()->where('source', 'local')->orderBy('sort')->take(2)->get()->each(
            fn ($f, $i) => \App\Models\PermissionFileUsage::create([
                'permission_id' => \App\Models\DownloadPermission::where('user_id', $demo->id)->where('course_id', $unity->id)->first()->id,
                'file_id' => $f->id,
                'used_downloads' => $i === 0 ? 2 : 0,
            ])
        );

        // مجوز نامحدود برای کاربر دوم روی Godot
        $godot = Course::where('slug', 'godot-4-indie')->first();
        DownloadPermission::create([
            'user_id' => $user2->id,
            'course_id' => $godot->id,
            'expires_at' => null,
            'max_downloads' => null,
            'used_downloads' => 0,
            'status' => 'active',
            'granted_by' => $admin->id,
        ]);

        // درخواست در انتظار بررسی برای دوره Unreal
        $unreal = Course::where('slug', 'unreal-engine-5-3d')->first();
        AccessRequest::create([
            'user_id' => $demo->id,
            'course_id' => $unreal->id,
            'status' => RequestStatus::Pending,
            'tracking_code' => '123456789',
            'user_note' => 'واریز از کارت به نام آرش محمدی',
        ]);

        // تیکت نمونه
        $ticket = Ticket::create([
            'user_id' => $demo->id,
            'subject' => 'خطا در دانلود فایل سورس پروژه Unity',
            'status' => TicketStatus::Answered,
            'priority' => TicketPriority::High,
            'last_reply_at' => now()->subHours(2),
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $demo->id,
            'is_staff' => false,
            'body' => "سلام، هنگام دانلود فایل سورس‌کد با پیغام «سهمیه دانلود به پایان رسیده» مواجه می‌شوم در حالی که فقط ۲ دانلود داشتم. لطفاً بررسی کنید.",
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'is_staff' => true,
            'body' => "سلام، ممنون از اطلاع‌رسانی.\nشمارنده دانلود شما بررسی و اصلاح شد؛ در صورت تکرار مشکل همین تیکت را پاسخ دهید.",
        ]);
    }

    /** ساخت یک فایل دموی واقعی (zip حاوی متن) در دیسک خصوصی */
    private function makeDemoFile(int $courseId, FileType $type, int $index): string
    {
        $dir = storage_path("app/private/files/{$courseId}");
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = 'demo-file-'.$index.'.zip';
        $path = $dir.'/'.$name;

        $zip = new ZipArchive();

        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) === true) {
            if ($type === FileType::Source) {
                $zip->addFromString('README.md', "# سورس‌کد پروژه دمو\n\nاین یک فایل نمونه برای پیش‌نمایش سایت است.\nدر استقرار واقعی، فایل‌های آموزشی خود را از پنل مدیریت آپلود کنید.\n");
                $zip->addFromString('scripts/player.gd', "extends CharacterBody2D\n\nconst SPEED = 300.0\n\nfunc _physics_process(delta):\n\tvar direction = Input.get_axis(\"left\", \"right\")\n\tvelocity.x = direction * SPEED\n\tmove_and_slide()\n");
                $zip->addFromString('project/settings.cfg', "[application]\nconfig/name=\"Demo Game\"\n");
            } else {
                $zip->addFromString('lesson-notes.txt', "یادداشت‌های قسمت {$index}\n\nاین فایل نمونه است؛ فایل واقعی ویدیو/متن را از پنل مدیریت آپلود کنید.\n");
            }
            $zip->close();
        }

        return "files/{$courseId}/{$name}";
    }
}
