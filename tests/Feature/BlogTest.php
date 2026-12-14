<?php

namespace Tests\Feature;

use App\Enums\BlogStatus;
use App\Models\BlogPost;
use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FeatureTestCase;

class BlogTest extends FeatureTestCase
{
    /** ادمین مقاله می‌سازد؛ تا وقتی پیش‌نویس است در سایت نمایش داده نمی‌شود */
    public function test_admin_can_create_post_and_draft_is_hidden(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.blog.store'), [
            'title' => 'آموزش Unity',
            'status' => 'draft',
            'body' => '<p>متن مقاله</p>',
        ]);

        $response->assertRedirect(route('admin.blog.index'))
            ->assertSessionHas('status');

        $post = BlogPost::firstOrFail();
        $this->assertSame('آموزش Unity', $post->title);
        $this->assertSame(BlogStatus::Draft, $post->status);
        $this->assertSame($this->admin->id, $post->author_id);
        $this->assertNull($post->published_at);

        // پیش‌نویس در بلاگ عمومی و صفحه مقاله دیده نمی‌شود
        $this->get(route('blog.index'))->assertOk()->assertDontSee('آموزش Unity');
        $this->get(route('blog.show', $post))->assertStatus(404);
    }

    /** انتشار مقاله: تاریخ انتشار خودکار + نمایش عمومی + شمارش بازدید */
    public function test_published_post_is_visible_and_counts_views(): void
    {
        $post = BlogPost::create([
            'author_id' => $this->admin->id,
            'title' => 'مقاله منتشر شده',
            'slug' => 'published-post',
            'body' => '<p>hello</p>',
            'status' => BlogStatus::Draft,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.blog.toggle', $post))
            ->assertRedirect();

        $post->refresh();
        $this->assertSame(BlogStatus::Published, $post->status);
        $this->assertNotNull($post->published_at);

        $this->get(route('blog.index'))->assertOk()->assertSee('مقاله منتشر شده');
        $this->get(route('blog.show', $post))->assertOk()->assertSee('hello');

        $this->assertSame(1, $post->fresh()->views);
    }

    /** کاور مقاله از مدیا پیکر: مسیر کتابخانه رسانه ثبت می‌شود */
    public function test_post_cover_from_media_picker_is_saved(): void
    {
        UploadedFile::fake()->image('cover.png')->storeAs('media', 'cover.png', 'public');

        Media::create([
            'uploaded_by' => $this->admin->id,
            'path' => 'media/cover.png',
            'original_name' => 'cover.png',
            'mime' => 'image/png',
            'size_bytes' => 100,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.blog.store'), [
                'title' => 'با کاور',
                'status' => 'published',
                'cover_path' => 'media/cover.png',
            ])
            ->assertRedirect(route('admin.blog.index'));

        $this->assertSame('media/cover.png', BlogPost::firstOrFail()->cover_path);
    }

    /** مسیر کاور نامعتبر / خطرناک رد می‌شود */
    public function test_post_cover_invalid_path_is_rejected(): void
    {
        $this->actingAs($this->admin);

        // مسیر با ../ به‌خاطر regex اعتبارسنجی رد می‌شود
        $this->post(route('admin.blog.store'), [
            'title' => 'حمله',
            'status' => 'draft',
            'cover_path' => '../other/secret.png',
        ])->assertSessionHasErrors('cover_path');

        $this->assertDatabaseCount('blog_posts', 0);
    }

    /** اسلاگ تکراری خودکار یکتا می‌شود */
    public function test_post_slug_is_unique(): void
    {
        $this->actingAs($this->admin);

        BlogPost::create(['title' => 'اولی', 'slug' => 'same-slug', 'status' => BlogStatus::Published]);

        $this->post(route('admin.blog.store'), [
            'title' => 'دومی',
            'slug' => 'same-slug',
            'status' => 'draft',
        ]);

        $slugs = BlogPost::query()->pluck('slug')->all();
        $this->assertCount(2, $slugs);
        $this->assertNotSame($slugs[0], $slugs[1]);
    }

    /** کاربر عادی و مهمان به مدیریت بلاگ دسترسی ندارند */
    public function test_normal_user_cannot_manage_blog(): void
    {
        $this->actingAs($this->user);

        $this->get(route('admin.blog.index'))->assertStatus(403);
        $this->post(route('admin.blog.store'), ['title' => 'x'])->assertStatus(403);
    }
}
