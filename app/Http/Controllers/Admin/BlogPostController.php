<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BlogStatus;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Media;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = (string) $request->query('status', 'all');

        $posts = BlogPost::query()
            ->with('author')
            ->when($q !== '', fn ($query) => $query->where('title', 'like', "%{$q}%"))
            ->when(in_array($status, ['draft', 'published'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(16)
            ->withQueryString();

        return view('admin.blog.index', compact('posts', 'q', 'status'));
    }

    public function create(): View
    {
        return view('admin.blog.create', ['post' => new BlogPost()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePost($request);
        $seoData = $this->extractSeoFields($data);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title']);
        $data['author_id'] = $request->user()->id;
        $data['cover_path'] = $this->resolveCoverPath($data['cover_path'] ?? null);
        $data['body'] = HtmlSanitizer::clean($data['body'] ?? null);

        $post = BlogPost::create($data);
        $post->syncPublishDate();
        $post->save();

        $this->syncSeo($post, $seoData);

        return redirect()->route('admin.blog.index')->with('status', 'مقاله با موفقیت ایجاد شد.');
    }

    public function edit(BlogPost $post): View
    {
        $post->load('seo');

        return view('admin.blog.edit', compact('post'));
    }

    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $data = $this->validatePost($request);
        $seoData = $this->extractSeoFields($data);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $post->id);
        $data['cover_path'] = $this->resolveCoverPath($data['cover_path'] ?? null);
        $data['body'] = HtmlSanitizer::clean($data['body'] ?? null);

        $post->fill($data);
        $post->syncPublishDate();
        $post->save();

        $this->syncSeo($post, $seoData);

        return back()->with('status', 'مقاله با موفقیت به‌روزرسانی شد.');
    }

    /** انتشار / بازگردانی به پیش‌نویس */
    public function toggleStatus(BlogPost $post): RedirectResponse
    {
        $post->status = $post->status === BlogStatus::Published ? BlogStatus::Draft : BlogStatus::Published;
        $post->syncPublishDate();
        $post->save();

        return back()->with('status', $post->status === BlogStatus::Published
            ? 'مقاله منتشر شد.'
            : 'مقاله به پیش‌نویس بازگردانده شد.');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        if ($post->cover_path && ! Media::isLibraryPath($post->cover_path)) {
            Storage::disk('public')->delete($post->cover_path);
        }

        $post->delete();

        return redirect()->route('admin.blog.index')->with('status', 'مقاله حذف شد.');
    }

    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9-]+$/i'],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'body' => ['nullable', 'string', 'max:200000'],
            'status' => ['required', 'in:'.implode(',', array_column(BlogStatus::cases(), 'value'))],
            'cover_path' => ['nullable', 'string', 'max:500', 'regex:#^[a-zA-Z0-9_\-/]+\.(jpg|jpeg|png|gif|webp)$#'],
            'seo_title' => ['nullable', 'string', 'max:160'],
            'seo_description' => ['nullable', 'string', 'max:320'],
            'seo_robots' => ['nullable', Rule::in(['index, follow', 'noindex, nofollow', 'noindex, follow', 'index, nofollow'])],
            'seo_canonical_url' => ['nullable', 'url:http,https', 'max:500'],
        ], [
            'title.required' => 'عنوان مقاله الزامی است.',
            'slug.regex' => 'اسلاگ فقط می‌تواند شامل حروف انگلیسی، عدد و خط تیره باشد.',
            'cover_path.regex' => 'مسیر تصویر کاور معتبر نیست.',
            'seo_canonical_url.url' => 'آدرس کانونیکال باید با http:// یا https:// شروع شود.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{title: ?string, description: ?string, robots: ?string, canonical_url: ?string}
     */
    private function extractSeoFields(array &$data): array
    {
        $seo = [
            'title' => isset($data['seo_title']) && trim((string) $data['seo_title']) !== '' ? trim((string) $data['seo_title']) : null,
            'description' => isset($data['seo_description']) && trim((string) $data['seo_description']) !== '' ? trim((string) $data['seo_description']) : null,
            'robots' => isset($data['seo_robots']) && trim((string) $data['seo_robots']) !== '' ? trim((string) $data['seo_robots']) : null,
            'canonical_url' => isset($data['seo_canonical_url']) && trim((string) $data['seo_canonical_url']) !== '' ? trim((string) $data['seo_canonical_url']) : null,
        ];

        unset($data['seo_title'], $data['seo_description'], $data['seo_robots'], $data['seo_canonical_url']);

        return $seo;
    }

    /**
     * @param  array{title: ?string, description: ?string, robots: ?string, canonical_url: ?string}  $seoData
     */
    private function syncSeo(BlogPost $post, array $seoData): void
    {
        $post->seo()->updateOrCreate([], $seoData);
    }

    private function resolveCoverPath(?string $path): ?string
    {
        if ($path === null || $path === '' || str_contains($path, '..')) {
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

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId = null): string
    {
        $slug = $slug ? Str::slug($slug) : '';

        if ($slug === '') {
            $transliterated = Str::slug($title);

            $slug = $transliterated !== '' ? $transliterated : 'post-'.Str::lower(Str::random(6));
        }

        $original = $slug;
        $i = 1;

        $query = BlogPost::where('slug', $slug);

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        while ($query->exists()) {
            $slug = $original.'-'.(++$i);
            $query = BlogPost::where('slug', $slug);
            if ($ignoreId) {
                $query->where('id', '!=', $ignoreId);
            }
        }

        return $slug;
    }
}
