<?php

namespace Tests\Feature;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FeatureTestCase;

/**
 * رگرسیون: خطای ۵۰۰ ذخیره تنظیمات (Cannot assign null to property of type string)
 * و خطای آپلود مستقیم تصویر از داخل ادیتور متن (کلید files[0] در Jodit نسخه ۴)
 */
class SettingsAndEditorUploadTest extends FeatureTestCase
{
    /* ================= ذخیره تنظیمات ================= */

    /** فیلدهای اختیاری خالی نباید باعث خطای ۵۰۰ شوند */
    public function test_settings_update_with_empty_optional_fields_does_not_crash(): void
    {
        $this->actingAs($this->admin);

        $response = $this->from(route('admin.settings.edit'))
            ->put(route('admin.settings.update'), [
                'site_name' => 'بازی‌فایل آکادمی',
                'about_title' => '',
                'about_text' => '',
                'contact_email' => '',
                'contact_phone' => '',
                'card_number' => '',
                'card_holder' => '',
                'payment_instructions' => '',
                'default_permission_days' => 30,
                'default_max_downloads' => 10,
                'download_link_ttl_minutes' => 15,
                'otp_expire_minutes' => 5,
                'otp_resend_seconds' => 60,
                'default_theme' => 'dark',
                'home_hero_title' => '',
                'home_hero_subtitle' => '',
            ]);

        $response->assertRedirect(route('admin.settings.edit'))
            ->assertSessionHas('status');

        $settings = app(\App\Settings\SiteSettings::class);

        $this->assertSame('', $settings->about_title);
        $this->assertSame('', $settings->about_text);
        $this->assertSame('dark', $settings->default_theme);
    }

    /** ذخیره تنظیمات همراه با فیلدهای پر شده و تصویر هیرو */
    public function test_settings_update_saves_filled_values(): void
    {
        $this->actingAs($this->admin);

        $response = $this->put(route('admin.settings.update'), [
            'site_name' => 'سایت تست',
            'about_title' => 'درباره ما',
            'about_text' => 'متن درباره ما',
            'default_permission_days' => 60,
            'default_max_downloads' => 20,
            'download_link_ttl_minutes' => 30,
            'otp_expire_minutes' => 3,
            'otp_resend_seconds' => 90,
            'default_theme' => 'light',
        ]);

        $response->assertRedirect();

        $settings = app(\App\Settings\SiteSettings::class);

        $this->assertSame('درباره ما', $settings->about_title);
        $this->assertSame(60, $settings->default_permission_days);
    }

    /* ================= آپلود از داخل ادیتور ================= */

    /** Jodit نسخه ۴ فایل را با کلید files[0] می‌فرستد؛ قبلاً خطا می‌داد */
    public function test_editor_upload_accepts_jodit_files_key(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson(route('admin.media.upload'), [
            'files' => [UploadedFile::fake()->image('editor.png')],
        ]);

        $response->assertOk()
            ->assertJsonStructure(['url', 'files', 'message'])
            ->assertJsonPath('files.0', fn ($url) => is_string($url) && str_contains($url, '/uploads/'));

        $this->assertDatabaseCount('media', 1);
        $media = Media::firstOrFail();
        Storage::disk('public')->assertExists($media->path);
    }

    /** آپلود چند تصویر هم‌زمان از ادیتور (files[0]، files[1]) */
    public function test_editor_upload_accepts_multiple_images(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson(route('admin.media.upload'), [
            'files' => [
                UploadedFile::fake()->image('one.png'),
                UploadedFile::fake()->image('two.jpg'),
            ],
        ]);

        $response->assertOk();

        $this->assertDatabaseCount('media', 2);

        $urls = $response->json('files');
        $this->assertCount(2, $urls);
        $this->assertSame($urls[0], $response->json('url'));
    }

    /** کلید file (فرم رسانه) و upload همچنان پذیرفته می‌شود */
    public function test_editor_upload_accepts_legacy_file_key(): void
    {
        $this->actingAs($this->admin);

        $this->postJson(route('admin.media.upload'), [
            'file' => UploadedFile::fake()->image('legacy.png'),
        ])->assertOk();

        $this->postJson(route('admin.media.upload'), [
            'upload' => UploadedFile::fake()->image('other.png'),
        ])->assertOk();

        $this->assertDatabaseCount('media', 2);
    }

    /** ادیتور فقط تصویر قبول می‌کند */
    public function test_editor_upload_rejects_non_image(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson(route('admin.media.upload'), [
            'files' => [UploadedFile::fake()->create('note.pdf', 50)],
        ]);

        $response->assertStatus(422);

        $this->assertDatabaseCount('media', 0);
    }

    /** کاربر مهمان نمی‌تواند به endpoint آپلود ادیتور دسترسی داشته باشد */
    public function test_editor_upload_requires_authentication(): void
    {
        $this->postJson(route('admin.media.upload'), [
            'files' => [UploadedFile::fake()->image('x.png')],
        ])->assertStatus(401);
    }

    /** مدیا پیکر ادیتور: فهرست JSON فقط تصاویر با جستجو و صفحه‌بندی */
    public function test_media_picker_list_returns_images_json(): void
    {
        $this->actingAs($this->admin);

        UploadedFile::fake()->image('q.png')->storeAs('media', 'q.png', 'public');
        Media::create([
            'uploaded_by' => $this->admin->id,
            'path' => 'media/q.png',
            'original_name' => 'q.png',
            'mime' => 'image/png',
            'size_bytes' => 100,
        ]);

        UploadedFile::fake()->create('doc.pdf', 10)->storeAs('media', 'doc.pdf', 'public');
        Media::create([
            'uploaded_by' => $this->admin->id,
            'path' => 'media/doc.pdf',
            'original_name' => 'doc.pdf',
            'mime' => 'application/pdf',
            'size_bytes' => 100,
        ]);

        $this->getJson(route('admin.media.list'))
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'url', 'name']], 'current_page', 'last_page', 'total'])
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('total', 1);

        $this->getJson(route('admin.media.list', ['q' => 'q.png']))
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    /** مدیا پیکر هم نیاز به احراز هویت ادمین دارد */
    public function test_media_picker_list_requires_authentication(): void
    {
        $this->getJson(route('admin.media.list'))->assertStatus(401);
    }
}
