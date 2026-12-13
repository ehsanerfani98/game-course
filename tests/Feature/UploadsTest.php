<?php

namespace Tests\Feature;

use App\Models\AccessRequest;
use App\Models\Media;
use App\Models\TicketMessage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FeatureTestCase;

class UploadsTest extends FeatureTestCase
{
    /** کاربر می‌تواند رسید عکس (png/jpg) بارگذاری کند */
    public function test_user_can_upload_receipt_image_with_access_request(): void
    {
        $this->actingAs($this->user);

        $receipt = UploadedFile::fake()->image('receipt.png');

        $response = $this->post(route('panel.courses.request', $this->course), [
            'tracking_code' => '123456',
            'receipt' => $receipt,
        ]);

        $response->assertRedirect();

        $request = AccessRequest::where('user_id', $this->user->id)->firstOrFail();

        $this->assertNotNull($request->receipt_path);
        Storage::disk('local')->assertExists($request->receipt_path);
    }

    /** رسید غیر تصویری پذیرفته نمی‌شود */
    public function test_receipt_must_be_image(): void
    {
        $this->actingAs($this->user);

        $response = $this->post(route('panel.courses.request', $this->course), [
            'receipt' => UploadedFile::fake()->create('receipt.pdf', 100),
        ]);

        $response->assertSessionHasErrors('receipt');
        $this->assertDatabaseCount('access_requests', 0);
    }

    /** تیکت می‌تواند تصویر پیوست داشته باشد */
    public function test_ticket_can_have_image_attachment(): void
    {
        $this->actingAs($this->user);

        $response = $this->post(route('panel.tickets.store'), [
            'subject' => 'مشکل در دانلود',
            'priority' => 'high',
            'body' => 'این یک متن تستی برای ثبت تیکت است.',
            'attachment' => UploadedFile::fake()->image('screenshot.jpg'),
        ]);

        $response->assertRedirect();

        $message = TicketMessage::firstOrFail();
        $this->assertNotNull($message->attachment_path);
        Storage::disk('local')->assertExists($message->attachment_path);
    }

    /** فقط صاحب تیکت یا ادمین می‌تواند پیوست را ببیند */
    public function test_ticket_attachment_is_private(): void
    {
        $this->actingAs($this->user);

        $this->post(route('panel.tickets.store'), [
            'subject' => 'مشکل در دانلود',
            'priority' => 'medium',
            'body' => 'این یک متن تستی برای ثبت تیکت است.',
            'attachment' => UploadedFile::fake()->image('shot.png'),
        ]);

        $message = TicketMessage::firstOrFail();

        // کاربر دیگر اجازه ندارد
        $other = \App\Models\User::create(['mobile' => '09123333333']);
        $this->actingAs($other)->get(route('tickets.attachment', $message))->assertForbidden();

        // ادمین اجازه دارد
        $this->actingAs($this->admin)->get(route('tickets.attachment', $message))->assertOk();
    }

    /** رسانه: آپلود چندتایی، کپی لینک و حذف فیزیکی */
    public function test_media_library_upload_and_delete_removes_physical_file(): void
    {
        $this->actingAs($this->admin);

        $this->post(route('admin.media.store'), [
            'file' => [
                UploadedFile::fake()->image('a.png'),
                UploadedFile::fake()->create('doc.pdf', 50),
            ],
        ]);

        $this->assertDatabaseCount('media', 2);

        $image = Media::where('mime', 'image/png')->firstOrFail();
        Storage::disk('public')->assertExists($image->path);

        // حذف از رسانه → فایل فیزیکی هم پاک می‌شود
        $this->post(route('admin.media.destroy'), [
            'media_id' => $image->id,
            '_method' => 'DELETE',
        ]);

        $this->assertDatabaseMissing('media', ['id' => $image->id]);
        Storage::disk('public')->assertMissing($image->path);
    }

    /** آپلود تصویر از داخل ادیتور (endpoint JSON رسانه) */
    public function test_editor_image_upload_returns_url(): void
    {
        $this->actingAs($this->admin);

        $response = $this->postJson(route('admin.media.upload'), [
            'file' => UploadedFile::fake()->image('editor.png'),
        ]);

        $response->assertOk()->assertJsonStructure(['url', 'message']);

        $this->assertDatabaseCount('media', 1);
    }

    /** ویرایش اطلاعات کاربر توسط ادمین */
    public function test_admin_can_edit_user_info(): void
    {
        $this->actingAs($this->admin);

        $response = $this->put(route('admin.users.update', $this->user), [
            'name' => 'نام جدید',
            'email' => 'new@example.com',
            'mobile' => '09121112222',
            'role' => 'user',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'name' => 'نام جدید',
            'email' => 'new@example.com',
            'mobile' => '09121112222',
        ]);
    }
}
