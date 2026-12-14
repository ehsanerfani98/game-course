<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\CourseComment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(): View
    {
        $comments = auth()->user()
            ->comments()
            ->with(['course', 'parent.user'])
            ->latest()
            ->paginate(20);

        return view('panel.comments.index', compact('comments'));
    }

    /** کاربر فقط نظرهای تأییدنشده خودش را می‌تواند حذف کند */
    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate(['comment_id' => ['required', 'exists:course_comments,id']]);

        $comment = CourseComment::findOrFail($data['comment_id']);
        $user = $request->user();

        abort_unless($comment->canBeDeletedBy($user), 403, 'حذف این نظر برای شما مجاز نیست.');

        $comment->delete();

        return back()->with('status', 'نظر شما حذف شد.');
    }
}
