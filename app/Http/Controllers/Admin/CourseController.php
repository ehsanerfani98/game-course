<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::withCount(['files', 'permissions', 'accessRequests'])
            ->orderBy('sort')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    public function create(): View
    {
        return view('admin.courses.create', ['course' => new Course()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateCourse($request);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title']);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('status', 'دوره با موفقیت ایجاد شد.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validateCourse($request);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $course->id);

        if ($request->hasFile('cover')) {
            if ($course->cover_path) {
                Storage::disk('public')->delete($course->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        }

        $course->update($data);

        return back()->with('status', 'دوره با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        if ($course->cover_path) {
            Storage::disk('public')->delete($course->cover_path);
        }

        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'دوره حذف شد.');
    }

    /** مدیریت فایل‌های دوره */
    public function files(Course $course): View
    {
        $course->load('files');

        return view('admin.courses.files', compact('course'));
    }

    public function storeFile(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validateFile($request);

        if ($data['source'] === 'local') {
            $uploaded = $request->file('file');
            $data['file_path'] = $uploaded->store("files/{$course->id}", 'local');
            $data['original_name'] = $uploaded->getClientOriginalName();
            $data['size_bytes'] = $uploaded->getSize();
        } else {
            $data['file_path'] = null;
            $data['original_name'] = null;
            $data['size_bytes'] = null;
        }

        $data['course_id'] = $course->id;

        $course->files()->create($data);

        return back()->with('status', 'فایل به دوره اضافه شد.');
    }

    public function updateFile(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'file_id' => ['required', 'exists:course_files,id'],
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:video,source,other'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'file_id.required' => 'فایل نامعتبر است.',
        ]);

        $file = $course->files()->where('id', $data['file_id'])->firstOrFail();

        $file->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'sort' => $data['sort'] ?? $file->sort,
        ]);

        return back()->with('status', 'فایل به‌روزرسانی شد.');
    }

    public function destroyFile(Course $course): RedirectResponse
    {
        $data = request()->validate(['file_id' => ['required', 'exists:course_files,id']]);

        $file = $course->files()->where('id', $data['file_id'])->firstOrFail();

        if ($file->file_path && $file->source === 'local') {
            Storage::disk('local')->delete($file->file_path);
        }

        $file->delete();

        return back()->with('status', 'فایل حذف شد.');
    }

    private function validateCourse(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/i'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'description' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999'],
            'level' => ['required', 'in:'.implode(',', array_column(CourseLevel::cases(), 'value'))],
            'status' => ['required', 'in:'.implode(',', array_column(CourseStatus::cases(), 'value'))],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ], [
            'title.required' => 'عنوان دوره الزامی است.',
            'price.required' => 'قیمت دوره الزامی است.',
            'slug.regex' => 'اسلاگ فقط می‌تواند شامل حروف انگلیسی، عدد و خط تیره باشد.',
            'cover.image' => 'کاور باید تصویر باشد.',
        ]);
    }

    private function validateFile(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:1000'],
            'type' => ['required', 'in:video,source,other'],
            'source' => ['required', 'in:local,external'],
            'file' => ['required_if:source,local', 'nullable', 'file', 'max:512000'],
            'external_url' => ['required_if:source,external', 'nullable', 'url', 'max:2048'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'title.required' => 'عنوان فایل الزامی است.',
            'file.required_if' => 'انتخاب فایل برای حالت «فایل سرور» الزامی است.',
            'external_url.required_if' => 'لینک فایل برای حالت «لینک خارجی» الزامی است.',
            'external_url.url' => 'آدرس لینک معتبر نیست.',
        ]);
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $slug = $slug ? Str::slug($slug) : '';

        if ($slug === '') {
            // برای عناوین فارسی از یک اسلاگ قابل قبول انگلیسی استفاده می‌کنیم
            $transliterated = Str::slug($title);

            $slug = $transliterated !== '' ? $transliterated : 'course-'.Str::lower(Str::random(6));
        }

        $original = $slug;
        $i = 1;

        $query = Course::where('slug', $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $original.'-'.(++$i);
            $query = Course::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return $slug;
    }
}
