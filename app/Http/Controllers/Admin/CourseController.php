<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\CourseLevel;
use App\Enums\CourseStatus;
use App\Models\Course;
use App\Models\CourseChapter;
use App\Models\Media;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

        // کاور: اولویت با فایل آپلودی قدیمی، سپس تصویر انتخاب‌شده از مدیا پیکر
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        } else {
            $data['cover_path'] = $this->resolveCoverPath($request->input('cover_path'));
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
            // فایل کاور قبلی از هاست حذف می‌شود تا فضا اشغال نماند (فایل کتابخانه رسانه حذف نمی‌شود)
            $this->deleteCoverFile($course->cover_path);
            $data['cover_path'] = $request->file('cover')->store('covers', 'public');
        } else {
            $newCover = $this->resolveCoverPath($request->input('cover_path'));

            if ($newCover !== $course->cover_path) {
                // کاور قبلی حذف می‌شود مگر اینکه فایل کتابخانه رسانه باشد
                $this->deleteCoverFile($course->cover_path);
            }

            $data['cover_path'] = $newCover;
        }

        $course->update($data);

        return back()->with('status', 'دوره با موفقیت به‌روزرسانی شد.');
    }

    /**
     * حذف فایل کاور از هاست؛ فایل‌های کتابخانه رسانه فقط از خود بخش رسانه حذف می‌شوند
     */
    private function deleteCoverFile(?string $path): void
    {
        if ($path && ! Media::isLibraryPath($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * اعتبارسنجی مسیر کاور انتخاب‌شده از مدیا پیکر
     * فقط مسیر کتابخانه رسانه یا فایل‌های قدیمی covers/ پذیرفته می‌شود.
     */
    private function resolveCoverPath(mixed $path): ?string
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return null;
        }

        if (Media::isLibraryPath($path)) {
            return $path;
        }

        if (str_starts_with($path, 'covers/') && Storage::disk('public')->exists($path)) {
            return $path;
        }

        return null;
    }

    public function destroy(Course $course): RedirectResponse
    {
        // حذف فیزیکی همه فایل‌های دوره از هاست (فایل‌ها یتیم باقی نمی‌مانند)
        foreach ($course->files as $file) {
            if ($file->file_path && $file->isLocal()) {
                Storage::disk('local')->delete($file->file_path);
            }
        }

        if ($course->cover_path && ! Media::isLibraryPath($course->cover_path)) {
            Storage::disk('public')->delete($course->cover_path);
        }

        // پاکسازی پوشه فایل‌های خصوصی دوره
        Storage::disk('local')->deleteDirectory("files/{$course->id}");

        $course->delete();

        return redirect()->route('admin.courses.index')->with('status', 'دوره حذف شد.');
    }

    /** مدیریت فایل‌ها و فصل‌های دوره */
    public function files(Course $course): View
    {
        $course->load(['files.chapter', 'chapters']);

        return view('admin.courses.files', compact('course'));
    }

    /* ==================== فصل‌ها (سرفصل‌ها) ==================== */

    public function storeChapter(Request $request, Course $course): RedirectResponse
    {
        $data = $this->validateChapter($request);

        $sort = (int) ($data['sort'] ?? ($course->chapters()->max('sort') + 1));

        $course->chapters()->create([
            'title' => $data['title'],
            'sort' => $sort,
        ]);

        return back()->with('status', 'فصل جدید اضافه شد.');
    }

    public function updateChapter(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'chapter_id' => ['required', 'exists:course_chapters,id'],
            'title' => ['required', 'string', 'max:200'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'chapter_id.required' => 'فصل نامعتبر است.',
            'title.required' => 'عنوان فصل الزامی است.',
        ]);

        $chapter = $course->chapters()->where('id', $data['chapter_id'])->firstOrFail();

        $chapter->update([
            'title' => $data['title'],
            'sort' => $data['sort'] ?? $chapter->sort,
        ]);

        return back()->with('status', 'فصل به‌روزرسانی شد.');
    }

    public function destroyChapter(Course $course): RedirectResponse
    {
        $data = request()->validate(['chapter_id' => ['required', 'exists:course_chapters,id']]);

        $chapter = $course->chapters()->where('id', $data['chapter_id'])->firstOrFail();

        // فایل‌های این فصل حذف نمی‌شوند؛ فقط بدون فصل می‌شوند
        $course->files()->where('chapter_id', $chapter->id)->update(['chapter_id' => null]);

        $chapter->delete();

        return back()->with('status', 'فصل حذف شد (فایل‌های آن بدون فصل شدند).');
    }

    /** جابجایی ترتیب فصل‌ها با درگ دراپ */
    public function reorderChapters(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer', 'exists:course_chapters,id'],
        ]);

        $validIds = $course->chapters()->pluck('id')->all();
        $validIds = array_map(fn ($id) => (int) $id, $validIds);

        DB::transaction(function () use ($data, $validIds) {
            foreach (array_values($data['order']) as $index => $chapterId) {
                if (in_array((int) $chapterId, $validIds, true)) {
                    CourseChapter::whereKey($chapterId)->update(['sort' => $index + 1]);
                }
            }
        });

        return back()->with('status', 'ترتیب فصل‌ها ذخیره شد.');
    }

    /** جابجایی ترتیب فایل‌ها (داخل فصل یا بین فصل‌ها) با درگ دراپ */
    public function reorderFiles(Request $request, Course $course): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array'],
            'items.*.file_id' => ['required', 'integer', 'exists:course_files,id'],
            'items.*.chapter_id' => ['nullable', 'integer', 'exists:course_chapters,id'],
        ]);

        $fileIds = array_map(fn ($item) => (int) $item['file_id'], $data['items']);
        $ownFileIds = $course->files()->pluck('id')->all();
        $ownFileIds = array_map(fn ($id) => (int) $id, $ownFileIds);

        DB::transaction(function () use ($data, $ownFileIds, $course) {
            foreach (array_values($data['items']) as $index => $item) {
                if (! in_array((int) $item['file_id'], $ownFileIds, true)) {
                    continue;
                }

                $chapterId = isset($item['chapter_id']) && $item['chapter_id'] !== null && $item['chapter_id'] !== ''
                    ? (int) $item['chapter_id']
                    : null;

                DB::table('course_files')
                    ->where('id', (int) $item['file_id'])
                    ->where('course_id', $course->id)
                    ->update([
                        'chapter_id' => $chapterId,
                        'sort' => $index + 1,
                    ]);
            }
        });

        return back()->with('status', 'ترتیب فایل‌ها ذخیره شد.');
    }

    /* ==================== فایل‌ها ==================== */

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

        // فصل انتخابی باید متعلق به همین دوره باشد
        $chapterId = $request->input('chapter_id');
        $data['chapter_id'] = $chapterId
            ? $course->chapters()->where('id', $chapterId)->value('id')
            : null;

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
            'chapter_id' => ['nullable', 'exists:course_chapters,id'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'file_id.required' => 'فایل نامعتبر است.',
        ]);

        $file = $course->files()->where('id', $data['file_id'])->firstOrFail();

        // فصل انتخابی باید متعلق به همین دوره باشد
        $chapterId = $data['chapter_id'] ?? null;
        if ($chapterId) {
            $chapterId = $course->chapters()->where('id', $chapterId)->value('id');
        }

        $file->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'type' => $data['type'],
            'chapter_id' => $chapterId ?: null,
            'sort' => $data['sort'] ?? $file->sort,
        ]);

        return back()->with('status', 'فایل به‌روزرسانی شد.');
    }

    public function destroyFile(Course $course): RedirectResponse
    {
        $data = request()->validate(['file_id' => ['required', 'exists:course_files,id']]);

        $file = $course->files()->where('id', $data['file_id'])->firstOrFail();

        if ($file->file_path && $file->isLocal()) {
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
            'description' => ['nullable', 'string', 'max:60000'],
            'price' => ['required', 'integer', 'min:0', 'max:999999999'],
            'discount_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'level' => ['required', 'in:'.implode(',', array_column(CourseLevel::cases(), 'value'))],
            'status' => ['required', 'in:'.implode(',', array_column(CourseStatus::cases(), 'value'))],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'cover_path' => ['nullable', 'string', 'max:500', 'regex:#^[a-zA-Z0-9_\-/]+\.(jpg|jpeg|png|gif|webp)$#'],
        ], [
            'title.required' => 'عنوان دوره الزامی است.',
            'price.required' => 'قیمت دوره الزامی است.',
            'slug.regex' => 'اسلاگ فقط می‌تواند شامل حروف انگلیسی، عدد و خط تیره باشد.',
            'cover.image' => 'کاور باید تصویر باشد.',
            'cover_path.regex' => 'مسیر تصویر کاور معتبر نیست.',
            'discount_percent.max' => 'درصد تخفیف حداکثر ۱۰۰ است.',
        ]);
    }

    private function validateChapter(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'sort' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'title.required' => 'عنوان فصل الزامی است.',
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
