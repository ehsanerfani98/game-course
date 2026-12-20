<?php

namespace Tests\Feature;

use App\Enums\BlogStatus;
use App\Enums\CommentStatus;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\UserRole;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\CourseComment;
use App\Models\CourseFile;
use App\Models\Media;
use App\Services\OtpService;
use App\Support\HtmlSanitizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Tests\Support\FeatureTestCase;

class SeoAndSecurityTest extends FeatureTestCase
{
    private function makeCourse(array $attributes = []): Course
    {
        return Course::create(array_merge([
            'title' => 'دوره نمونه',
            'slug' => 'sample-course-'.uniqid(),
            'price' => 100000,
            'level' => CourseLevel::Beginner,
            'status' => CourseStatus::Published,
        ], $attributes));
    }

    public function test_security_headers_and_strict_permissions_policy_are_present(): void
    {
        foreach (['/', '/admin/settings'] as $uri) {
            $response = $this->actingAs($this->admin)->get($uri);
            $response->assertOk();

            $policy = (string) $response->headers->get('Permissions-Policy');
            $this->assertStringContainsString('local-network-access=()', $policy);
            $this->assertStringContainsString('loopback-network=()', $policy);
            $this->assertStringContainsString('camera=()', $policy);
            $this->assertStringContainsString('microphone=()', $policy);
            $this->assertStringContainsString('geolocation=()', $policy);

            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
    }

    public function test_robots_headers_allow_public_and_block_private_routes(): void
    {
        $this->get('/')->assertHeader('X-Robots-Tag', 'all');
        $this->get('/courses')->assertHeader('X-Robots-Tag', 'all');
        $this->get('/blog')->assertHeader('X-Robots-Tag', 'all');
        $this->get('/about')->assertHeader('X-Robots-Tag', 'all');

        $this->get('/auth/login')->assertHeader('X-Robots-Tag', 'none');
        $this->actingAs($this->admin)->get('/admin/settings')->assertHeader('X-Robots-Tag', 'none');
        $this->actingAs($this->admin)->get('/panel')->assertHeader('X-Robots-Tag', 'none');
    }

    public function test_html_sanitizer_strips_xss_and_rewrites_localhost_upload_urls(): void
    {
        $dirty = '<p>سلام</p><script>alert(1)</script><img src="http://127.0.0.1:8000/uploads/media/pic.jpg" onerror="alert(2)"><img src="http://localhost:9999/secret.png"><a href="javascript:alert(3)">کلیک</a>';

        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringContainsString('<p>سلام</p>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onerror', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('127.0.0.1', $clean);
        $this->assertStringNotContainsString('localhost', $clean);
        $this->assertStringContainsString('src="/uploads/media/pic.jpg"', $clean);
    }

    public function test_admin_settings_sanitizes_about_text_and_blocks_dangerous_hero_upload(): void
    {
        $malicious = UploadedFile::fake()->create('shell.php', 10, 'application/x-httpd-php');

        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'تست آکادمی',
                'default_permission_days' => 30,
                'default_max_downloads' => 5,
                'download_link_ttl_minutes' => 15,
                'otp_expire_minutes' => 5,
                'otp_resend_seconds' => 60,
                'default_theme' => 'light',
                'home_hero_image' => $malicious,
            ])
            ->assertSessionHasErrors('home_hero_image');

        $this->actingAs($this->admin)
            ->put(route('admin.settings.update'), [
                'site_name' => 'تست آکادمی',
                'about_text' => '<p>متن امن</p><script>alert("xss")</script><img src="http://localhost:8000/uploads/media/a.png">',
                'default_permission_days' => 30,
                'default_max_downloads' => 5,
                'download_link_ttl_minutes' => 15,
                'otp_expire_minutes' => 5,
                'otp_resend_seconds' => 60,
                'default_theme' => 'light',
            ])
            ->assertRedirect();

        $page = $this->actingAs($this->admin)->get(route('admin.settings.edit'));
        $page->assertOk();
        $page->assertDontSee('localhost:8000/uploads', false);
        $page->assertSee('/uploads/media/a.png', false);
        $page->assertDontSee('alert("xss")', false);

        $about = $this->get('/about');
        $about->assertOk();
        $about->assertSee('متن امن');
        $about->assertDontSee('alert("xss")', false);
        $about->assertSee('/uploads/media/a.png', false);
    }

    public function test_media_store_blocks_php_and_svg_and_list_returns_relative_urls(): void
    {
        $phpFile = UploadedFile::fake()->create('evil.php', 5, 'application/x-httpd-php');
        $this->actingAs($this->admin)
            ->post(route('admin.media.store'), ['file' => [$phpFile]])
            ->assertSessionHasErrors('file');

        $svgFile = UploadedFile::fake()->create('xss.svg', 5, 'image/svg+xml');
        $this->actingAs($this->admin)
            ->post(route('admin.media.store'), ['file' => [$svgFile]])
            ->assertSessionHasErrors('file');

        Media::create([
            'uploaded_by' => $this->admin->id,
            'path' => 'media/2026-12/sample.png',
            'original_name' => 'sample.png',
            'mime' => 'image/png',
            'size_bytes' => 1234,
        ]);

        $response = $this->actingAs($this->admin)->getJson(route('admin.media.list'));
        $response->assertOk();
        $url = $response->json('data.0.url');
        $this->assertSame('/uploads/media/2026-12/sample.png', $url);
    }

    public function test_course_public_page_does_not_leak_comments_from_other_courses(): void
    {
        $courseA = $this->makeCourse(['title' => 'دوره اول', 'slug' => 'course-a']);
        $courseB = $this->makeCourse(['title' => 'دوره دوم', 'slug' => 'course-b']);

        CourseComment::create([
            'course_id' => $courseA->id,
            'user_id' => $this->user->id,
            'body' => 'نظر اختصاصی دوره اول',
            'status' => CommentStatus::Approved,
        ]);

        CourseComment::create([
            'course_id' => $courseB->id,
            'user_id' => $this->user->id,
            'body' => 'نظر اختصاصی دوره دوم',
            'status' => CommentStatus::Approved,
        ]);

        $response = $this->get(route('courses.show', $courseA));
        $response->assertOk();
        $response->assertSee('نظر اختصاصی دوره اول');
        $response->assertDontSee('نظر اختصاصی دوره دوم');
    }

    public function test_reorder_files_ignores_chapter_from_another_course(): void
    {
        $courseA = $this->makeCourse(['slug' => 'course-alpha']);
        $courseB = $this->makeCourse(['slug' => 'course-beta']);

        $foreignChapter = CourseChapter::create([
            'course_id' => $courseB->id,
            'title' => 'فصل دوره دیگر',
            'sort' => 1,
        ]);

        $file = CourseFile::create([
            'course_id' => $courseA->id,
            'title' => 'فایل اول',
            'type' => 'video',
            'source' => 'external',
            'external_url' => 'https://example.com/video.mp4',
            'sort' => 1,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.courses.files.reorder', $courseA), [
                'items' => [
                    ['file_id' => $file->id, 'chapter_id' => $foreignChapter->id],
                ],
            ])
            ->assertRedirect();

        $this->assertNull($file->fresh()->chapter_id);
    }

    public function test_admin_cannot_demote_own_account(): void
    {
        $this->actingAs($this->admin)
            ->put(route('admin.users.update', $this->admin), [
                'name' => $this->admin->name,
                'mobile' => $this->admin->mobile,
                'role' => UserRole::User->value,
            ])
            ->assertSessionHasErrors('role');

        $this->assertTrue($this->admin->fresh()->isAdmin());
    }

    public function test_otp_code_is_hashed_in_cache(): void
    {
        config(['services.sms.driver' => 'log']);
        $otp = app(OtpService::class);
        $mobile = '09123334455';

        $result = $otp->request($mobile);
        $this->assertTrue($result['ok']);
        $this->assertNotNull($result['dev_code']);

        $cached = Cache::get("otp:code:{$mobile}");
        $this->assertIsString($cached);
        $this->assertNotSame($result['dev_code'], $cached);
        $this->assertSame(64, strlen($cached));

        $this->assertTrue($otp->verify($mobile, $result['dev_code']));
    }

    public function test_laravel_seo_renders_meta_og_canonical_and_json_ld_across_public_pages(): void
    {
        $course = $this->makeCourse([
            'title' => 'آموزش ساخت بازی با یونیتی',
            'slug' => 'unity-game-dev',
            'subtitle' => 'دوره جامع پروژه‌محور یونیتی',
            'status' => CourseStatus::Published,
            'price' => 500000,
        ]);

        $course->seo()->updateOrCreate([], [
            'title' => 'عنوان سئو اختصاصی یونیتی',
            'description' => 'توضیحات متا اختصاصی برای دوره یونیتی',
        ]);

        $post = BlogPost::create([
            'author_id' => $this->admin->id,
            'title' => 'راهنمای شروع بازی‌سازی مستقل',
            'slug' => 'indie-gamedev-guide',
            'excerpt' => 'نکات کلیدی برای شروع ساخت بازی مستقل',
            'body' => '<p>محتوای آموزشی مقاله</p>',
            'status' => BlogStatus::Published,
            'published_at' => now(),
        ]);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('<link rel="canonical"', false);
        $home->assertSee('property="og:title"', false);
        $home->assertSee('application/ld+json', false);
        $home->assertSee('EducationalOrganization', false);
        $home->assertSee('/feed/blog', false);

        $coursePage = $this->get(route('courses.show', $course));
        $coursePage->assertOk();
        $coursePage->assertSee('عنوان سئو اختصاصی یونیتی');
        $coursePage->assertSee('توضیحات متا اختصاصی برای دوره یونیتی');
        $coursePage->assertSee('"@type":"Course"', false);
        $coursePage->assertSee('"@type":"BreadcrumbList"', false);

        $blogPage = $this->get(route('blog.show', $post));
        $blogPage->assertOk();
        $blogPage->assertSee('راهنمای شروع بازی‌سازی مستقل');
        $blogPage->assertSee('property="og:type" content="article"', false);
        $blogPage->assertSee('"@type":"Article"', false);
        $blogPage->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_sitemap_robots_and_atom_feeds_work(): void
    {
        $publishedCourse = $this->makeCourse(['title' => 'دوره منتشرشده', 'slug' => 'pub-course', 'status' => CourseStatus::Published]);
        $draftCourse = $this->makeCourse(['title' => 'دوره پیش‌نویس', 'slug' => 'draft-course', 'status' => CourseStatus::Draft]);

        $publishedPost = BlogPost::create([
            'author_id' => $this->admin->id,
            'title' => 'مقاله منتشرشده',
            'slug' => 'pub-post',
            'body' => '<p>متن</p>',
            'status' => BlogStatus::Published,
            'published_at' => now(),
        ]);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $this->assertStringContainsString('application/xml', (string) $sitemap->headers->get('Content-Type'));
        $sitemap->assertSee(route('courses.show', $publishedCourse), false);
        $sitemap->assertSee(route('blog.show', $publishedPost), false);
        $sitemap->assertDontSee(route('courses.show', $draftCourse), false);

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee('Disallow: /admin', false);
        $robots->assertSee('Sitemap: '.route('seo.sitemap'), false);

        $this->get('/feed/blog')->assertOk()->assertSee('مقاله منتشرشده');
        $this->get('/feed/courses')->assertOk()->assertSee('دوره منتشرشده');
    }
}
