<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogPublicController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::published()
            ->latest('published_at')
            ->latest('id')
            ->paginate(9)
            ->withQueryString();

        return view('blog.index', compact('posts'));
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->status === \App\Enums\BlogStatus::Published, 404);

        $post->load('author');

        // شمارش بازدید (بدون توقف پاسخ در صورت خطا)
        try {
            $post->timestamps = false;
            $post->increment('views');
            $post->timestamps = true;
        } catch (\Throwable) {
        }

        $recent = BlogPost::published()
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('blog.show', compact('post', 'recent'));
    }
}
