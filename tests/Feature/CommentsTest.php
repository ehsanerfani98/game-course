<?php

namespace Tests\Feature;

use App\Enums\CommentStatus;
use App\Models\CourseComment;
use Tests\Support\FeatureTestCase;

class CommentsTest extends FeatureTestCase
{
    /** کاربر وارد شده نظر ثبت می‌کند؛ نظر در انتظار تأیید است و برای عموم دیده نمی‌شود */
    public function test_user_can_post_comment_and_it_stays_pending(): void
    {
        $this->actingAs($this->user);

        $response = $this->from(route('courses.show', $this->course))
            ->post(route('courses.comments.store', $this->course), [
                'body' => 'این دوره عالی بود، ممنون!',
            ]);

        $response->assertRedirect(route('courses.show', $this->course))
            ->assertSessionHas('status');

        $comment = CourseComment::firstOrFail();
        $this->assertSame(CommentStatus::Pending, $comment->status);
        $this->assertSame($this->user->id, $comment->user_id);
        $this->assertNull($comment->parent_id);
    }

    /** مهمان نمی‌تواند نظر بدهد */
    public function test_guest_cannot_post_comment(): void
    {
        $this->post(route('courses.comments.store', $this->course), ['body' => 'سلام'])
            ->assertRedirect(route('auth.login'));

        $this->assertDatabaseCount('course_comments', 0);
    }

    /** نظر تأییدشده در صفحه دوره نمایش داده می‌شود؛ نظر در انتظار فقط برای صاحبش با برچسب */
    public function test_only_approved_comments_are_public(): void
    {
        $approved = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->user->id,
            'body' => 'نظر تأیید شده',
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        $pending = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->user->id,
            'body' => 'نظر در انتظار',
            'status' => CommentStatus::Pending,
        ]);

        // کاربر دیگر نظر در انتظار را نبیند
        $this->actingAs($this->admin)
            ->get(route('courses.show', $this->course))
            ->assertOk()
            ->assertSee('نظر تأیید شده')
            ->assertDontSee('نظر در انتظار');

        // صاحب نظرِ در انتظار، آن را با وضعیت می‌بیند
        $this->actingAs($this->user)
            ->get(route('courses.show', $this->course))
            ->assertOk()
            ->assertSee('نظر در انتظار')
            ->assertSee('در انتظار تأیید');

        $this->assertNotNull($approved);
        $this->assertNotNull($pending);
    }

    /** گردش کار کامل: ثبت توسط کاربر → تأیید مدیر → نمایش + پاسخ مدیر */
    public function test_admin_approves_and_replies_flow(): void
    {
        $this->actingAs($this->user);
        $this->post(route('courses.comments.store', $this->course), ['body' => 'سوال درباره فصل ۲']);
        $comment = CourseComment::firstOrFail();

        // کاربر عادی نمی‌تواند نظر را تأیید کند
        $this->actingAs($this->user)
            ->post(route('admin.comments.approve'), ['comment_id' => $comment->id])
            ->assertStatus(403);

        $this->actingAs($this->admin);
        $this->post(route('admin.comments.approve'), ['comment_id' => $comment->id])
            ->assertRedirect()
            ->assertSessionHas('status');

        $comment->refresh();
        $this->assertSame(CommentStatus::Approved, $comment->status);
        $this->assertNotNull($comment->approved_at);

        // پاسخ مدیر به‌صورت خودکار تأییدشده ثبت می‌شود
        $this->post(route('admin.comments.reply'), [
            'comment_id' => $comment->id,
            'body' => 'ممنون؛ به‌زودی فصل ۲ کامل می‌شود.',
        ])->assertRedirect()->assertSessionHas('status');

        $reply = CourseComment::where('parent_id', $comment->id)->firstOrFail();
        $this->assertSame(CommentStatus::Approved, $reply->status);
        $this->assertSame($this->admin->id, $reply->user_id);

        // پاسخ در صفحه عمومی دیده می‌شود
        $this->get(route('courses.show', $this->course))
            ->assertOk()
            ->assertSee('به‌زودی فصل ۲ کامل می‌شود.')
            ->assertSee('پاسخ مدیریت');
    }

    /** رد نظر باعث حذف نمایش عمومی آن می‌شود */
    public function test_admin_can_reject_comment(): void
    {
        $comment = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->user->id,
            'body' => 'نظر برای رد شدن',
            'status' => CommentStatus::Pending,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.comments.reject'), ['comment_id' => $comment->id])
            ->assertRedirect();

        $this->assertSame(CommentStatus::Rejected, $comment->fresh()->status);

        $this->get(route('courses.show', $this->course))->assertOk()->assertDontSee('نظر برای رد شدن');
    }

    /** کاربر می‌تواند نظر تأییدنشده خودش را حذف کند اما نظر تأییدشده را نه */
    public function test_user_can_delete_own_unapproved_comment_only(): void
    {
        $pending = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->user->id,
            'body' => 'حذف من',
            'status' => CommentStatus::Pending,
        ]);

        $approved = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->user->id,
            'body' => 'منتشر شده',
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        $this->actingAs($this->user);

        $this->delete(route('panel.comments.destroy'), ['comment_id' => $pending->id])
            ->assertRedirect()
            ->assertSessionHas('status');

        $this->assertModelMissing($pending);

        $this->delete(route('panel.comments.destroy'), ['comment_id' => $approved->id])
            ->assertStatus(403);

        $this->assertModelExists($approved);
    }

    /** پاسخ کاربر فقط به یکی از نظرهای تأییدشده همان دوره ممکن است */
    public function test_user_reply_needs_valid_approved_parent(): void
    {
        $approved = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->admin->id,
            'body' => 'نظر والد',
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        $rejected = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->admin->id,
            'body' => 'نظر رد شده',
            'status' => CommentStatus::Rejected,
        ]);

        $this->actingAs($this->user);

        $this->post(route('courses.comments.store', $this->course), [
            'body' => 'پاسخ به تأیید شده',
            'parent_id' => $approved->id,
        ]);

        $this->assertSame($approved->id, CourseComment::where('body', 'پاسخ به تأیید شده')->firstOrFail()->parent_id);

        // والد رد شده → parent نادیده گرفته می‌شود (نظر مستقل ثبت می‌شود)
        $this->post(route('courses.comments.store', $this->course), [
            'body' => 'پاسخ به رد شده',
            'parent_id' => $rejected->id,
        ]);

        $this->assertNull(CourseComment::where('body', 'پاسخ به رد شده')->firstOrFail()->parent_id);
    }

    /** حذف والد، پاسخ‌ها را هم حذف می‌کند */
    public function test_deleting_parent_deletes_replies(): void
    {
        $parent = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->user->id,
            'body' => 'والد',
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        $reply = CourseComment::create([
            'course_id' => $this->course->id,
            'user_id' => $this->admin->id,
            'parent_id' => $parent->id,
            'body' => 'پاسخ',
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        $this->actingAs($this->admin)
            ->delete(route('admin.comments.destroy'), ['comment_id' => $parent->id])
            ->assertRedirect();

        $this->assertDatabaseMissing('course_comments', ['id' => $reply->id]);
    }
}
