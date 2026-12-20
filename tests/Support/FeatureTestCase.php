<?php

namespace Tests\Support;

use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Enums\FileSource;
use App\Enums\FileType;
use App\Enums\UserRole;
use App\Models\Course;
use App\Models\CourseFile;
use App\Models\DownloadPermission;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

abstract class FeatureTestCase extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $user;

    protected Course $course;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Admin',
            'mobile' => '09120000000',
            'role' => UserRole::Admin,
        ]);

        $this->user = User::create([
            'name' => 'User',
            'mobile' => '09121111111',
            'role' => UserRole::User,
        ]);

        $this->course = Course::create([
            'title' => 'دوره تستی',
            'slug' => 'test-course',
            'price' => 100000,
            'level' => CourseLevel::Beginner,
            'status' => CourseStatus::Published,
        ]);
    }

    protected function createCourseFile(array $attributes = []): CourseFile
    {
        $file = UploadedFile::fake()->create('demo.zip', 10);

        return $this->course->files()->create(array_merge([
            'title' => 'فایل تستی',
            'type' => FileType::Video,
            'source' => FileSource::Local,
            'file_path' => $file->store("files/{$this->course->id}", 'local'),
            'sort' => 0,
        ], $attributes));
    }

    protected function grantPermission(User $user, Course $course, array $attributes = []): DownloadPermission
    {
        return DownloadPermission::create(array_merge([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'status' => 'active',
        ], $attributes));
    }
}
