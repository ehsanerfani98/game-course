<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseChapter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\FeatureTestCase;

class AdminFileManagementTest extends FeatureTestCase
{
    /** حذف فایل با فرم POST+_method=DELETE باید کار کند و فایل فیزیکی هم پاک شود */
    public function test_admin_can_delete_course_file_and_physical_file_is_removed(): void
    {
        $this->actingAs($this->admin);

        $courseFile = $this->createCourseFile();
        $path = $courseFile->file_path;

        Storage::disk('local')->assertExists($path);

        $response = $this->from('/admin/courses/'.$this->course->slug.'/files')
            ->post(route('admin.courses.files.destroy', $this->course), [
                'file_id' => $courseFile->id,
                '_method' => 'DELETE',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('course_files', ['id' => $courseFile->id]);
        Storage::disk('local')->assertMissing($path);
    }

    /** ایجاد فصل و انتقال فایل به فصل با درگ‌دراپ (endpoint ترتیب) */
    public function test_admin_can_reorder_files_between_chapters(): void
    {
        $this->actingAs($this->admin);

        $chapterA = $this->course->chapters()->create(['title' => 'فصل ۱', 'sort' => 1]);
        $chapterB = $this->course->chapters()->create(['title' => 'فصل ۲', 'sort' => 2]);

        $fileA = $this->createCourseFile(['chapter_id' => $chapterA->id, 'sort' => 1]);
        $fileB = $this->createCourseFile(['chapter_id' => $chapterA->id, 'sort' => 2]);

        // جابجایی fileA به فصل ۲ و فایل fileB به فصل ۱ با ترتیب جدید
        $response = $this->post(route('admin.courses.files.reorder', $this->course), [
            'items' => [
                ['file_id' => $fileB->id, 'chapter_id' => $chapterB->id],
                ['file_id' => $fileA->id, 'chapter_id' => $chapterA->id],
            ],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('course_files', ['id' => $fileB->id, 'chapter_id' => $chapterB->id, 'sort' => 1]);
        $this->assertDatabaseHas('course_files', ['id' => $fileA->id, 'chapter_id' => $chapterA->id, 'sort' => 2]);
    }

    /** ترتیب فصل‌ها با درگ‌دراپ ذخیره می‌شود */
    public function test_admin_can_reorder_chapters(): void
    {
        $this->actingAs($this->admin);

        $chapterA = $this->course->chapters()->create(['title' => 'فصل ۱', 'sort' => 1]);
        $chapterB = $this->course->chapters()->create(['title' => 'فصل ۲', 'sort' => 2]);

        $response = $this->post(route('admin.courses.chapters.reorder', $this->course), [
            'order' => [$chapterB->id, $chapterA->id],
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('course_chapters', ['id' => $chapterB->id, 'sort' => 1]);
        $this->assertDatabaseHas('course_chapters', ['id' => $chapterA->id, 'sort' => 2]);
    }

    /** حذف فصل، فایل‌ها را حذف نمی‌کند بلکه بدون فصل می‌کند */
    public function test_deleting_chapter_keeps_files_without_chapter(): void
    {
        $this->actingAs($this->admin);

        $chapter = $this->course->chapters()->create(['title' => 'فصل ۱', 'sort' => 1]);
        $courseFile = $this->createCourseFile(['chapter_id' => $chapter->id]);

        $response = $this->from('/admin/courses/'.$this->course->slug.'/files')
            ->post(route('admin.courses.chapters.destroy', $this->course), [
                'chapter_id' => $chapter->id,
                '_method' => 'DELETE',
            ]);

        $response->assertRedirect();
        $this->assertDatabaseMissing('course_chapters', ['id' => $chapter->id]);
        $this->assertDatabaseHas('course_files', ['id' => $courseFile->id, 'chapter_id' => null]);
    }

    /** حذف کل دوره، فایل‌های فیزیکی و کاور را هم پاک می‌کند */
    public function test_deleting_course_removes_physical_files(): void
    {
        $this->actingAs($this->admin);

        $courseFile = $this->createCourseFile();
        $path = $courseFile->file_path;

        $cover = UploadedFile::fake()->image('cover.png');
        $this->course->update(['cover_path' => $cover->store('covers', 'public')]);
        $coverPath = $this->course->cover_path;

        $response = $this->delete(route('admin.courses.destroy', $this->course));

        $response->assertRedirect();
        Storage::disk('local')->assertMissing($path);
        Storage::disk('public')->assertMissing($coverPath);
    }

    /** ذخیره درصد تخفیف در فرم دوره */
    public function test_course_can_be_created_with_discount_percent(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post(route('admin.courses.store'), [
            'title' => 'دوره تخفیف‌دار',
            'price' => 200000,
            'discount_percent' => 25,
            'level' => 'beginner',
            'status' => 'published',
        ]);

        $response->assertRedirect();

        $course = Course::where('title', 'دوره تخفیف‌دار')->firstOrFail();
        $this->assertSame(25, $course->discount_percent);
        $this->assertSame(150000, $course->finalPrice());
        $this->assertTrue($course->hasDiscount());
    }
}
