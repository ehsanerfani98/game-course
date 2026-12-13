<?php

namespace Tests\Feature;

use App\Models\PermissionFileUsage;
use Illuminate\Support\Facades\URL;
use Tests\Support\FeatureTestCase;

class DownloadQuotaTest extends FeatureTestCase
{
    /** سهمیه دانلود برای هر لینک/فایل جدا است نه کل فایل‌ها */
    public function test_download_quota_is_per_file_not_shared(): void
    {
        $this->actingAs($this->user);

        $fileA = $this->createCourseFile(['title' => 'فایل A']);
        $fileB = $this->createCourseFile(['title' => 'فایل B']);

        $this->grantPermission($this->user, $this->course, ['max_downloads' => 1]);

        // اولین دانلود فایل A موفق
        $urlA = URL::temporarySignedRoute('download.file', now()->addMinutes(5), ['file' => $fileA->id]);
        $this->get($urlA)->assertOk();

        // دومین دانلود همان فایل A باید بلاک شود (سهمیه همان فایل تمام شده)
        $urlA2 = URL::temporarySignedRoute('download.file', now()->addMinutes(5), ['file' => $fileA->id]);
        $this->get($urlA2)->assertForbidden();

        // اما فایل B هنوز سهمیه دارد و باید دانلود شود
        $urlB = URL::temporarySignedRoute('download.file', now()->addMinutes(5), ['file' => $fileB->id]);
        $this->get($urlB)->assertOk();

        // شمارش مصرف به‌تفکیک فایل
        $this->assertSame(1, PermissionFileUsage::where('file_id', $fileA->id)->value('used_downloads'));
        $this->assertSame(1, PermissionFileUsage::where('file_id', $fileB->id)->value('used_downloads'));

        // شمارنده کل مجوز برای آمار = ۲
        $this->assertSame(2, $this->user->permissions()->first()->used_downloads);

        // شمارنده هر فایل هم به‌روز شده است
        $this->assertSame(1, $fileA->fresh()->downloads_count);
        $this->assertSame(1, $fileB->fresh()->downloads_count);
    }

    /** دانلود فایل خارجی هم سهمیه همان لینک را مصرف می‌کند */
    public function test_external_file_download_consumes_link_quota(): void
    {
        $this->actingAs($this->user);

        $external = $this->createCourseFile([
            'source' => 'external',
            'external_url' => 'https://example.com/file.zip',
            'file_path' => null,
        ]);

        $this->grantPermission($this->user, $this->course, ['max_downloads' => 2]);

        $url = URL::temporarySignedRoute('download.file', now()->addMinutes(5), ['file' => $external->id]);

        $this->get($url)->assertRedirect('https://example.com/file.zip');
        $this->assertSame(1, $external->fresh()->downloads_count);
    }
}
