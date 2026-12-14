<?php

namespace Tests\Feature;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FeatureTestCase;

/**
 * کاربر عادی نباید به هیچ‌کدام از بخش رسانه (مدیریتی) دسترسی داشته باشد؛
 * همه مسیرهای رسانه فقط برای ادمین مجاز هستند.
 */
class MediaAccessTest extends FeatureTestCase
{
    public function test_normal_user_cannot_view_media_index(): void
    {
        $this->actingAs($this->user);

        $this->get(route('admin.media.index'))->assertStatus(403);
    }

    public function test_normal_user_cannot_upload_via_media_store(): void
    {
        $this->actingAs($this->user);

        $this->post(route('admin.media.store'), [
            'file' => [UploadedFile::fake()->image('x.png')],
        ])->assertStatus(403);
    }

    public function test_normal_user_cannot_upload_via_editor_endpoint(): void
    {
        $this->actingAs($this->user);

        $this->postJson(route('admin.media.upload'), [
            'files' => [UploadedFile::fake()->image('x.png')],
        ])->assertStatus(403);
    }

    public function test_normal_user_cannot_list_media_for_picker(): void
    {
        $this->actingAs($this->user);

        $this->getJson(route('admin.media.list'))->assertStatus(403);
    }

    public function test_normal_user_cannot_delete_media(): void
    {
        $this->actingAs($this->user);

        UploadedFile::fake()->image('d.png')->storeAs('media', 'd.png', 'public');

        $media = Media::create([
            'uploaded_by' => $this->admin->id,
            'path' => 'media/d.png',
            'original_name' => 'd.png',
            'mime' => 'image/png',
            'size_bytes' => 100,
        ]);

        $this->delete(route('admin.media.destroy'), ['media_id' => $media->id])
            ->assertStatus(403);

        $this->assertModelExists($media);
    }

    public function test_admin_has_full_media_access(): void
    {
        $this->actingAs($this->admin);

        $this->get(route('admin.media.index'))->assertOk();

        $this->postJson(route('admin.media.upload'), [
            'files' => [UploadedFile::fake()->image('ok.png')],
        ])->assertOk();

        $this->getJson(route('admin.media.list'))->assertOk();
    }

    /** مسیر کتابخانه رسانه: هست یا نیست (برای کاور/هیرو) */
    public function test_media_library_path_detection(): void
    {
        UploadedFile::fake()->image('lib.png')->storeAs('media', 'lib.png', 'public');

        Media::create([
            'uploaded_by' => $this->admin->id,
            'path' => 'media/lib.png',
            'original_name' => 'lib.png',
            'mime' => 'image/png',
            'size_bytes' => 100,
        ]);

        $this->assertTrue(Media::isLibraryPath('media/lib.png'));
        $this->assertFalse(Media::isLibraryPath('media/unknown.png'));
        $this->assertFalse(Media::isLibraryPath('../evil.png'));
        $this->assertFalse(Media::isLibraryPath(''));
        $this->assertFalse(Media::isLibraryPath(null));
    }
}
