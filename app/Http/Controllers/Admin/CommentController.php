<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CommentStatus;
use App\Http\Controllers\Controller;
use App\Models\CourseComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CommentController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $status = (string) $request->query('status', 'all');

        $comments = CourseComment::query()
            ->with(['user', 'course', 'parent.user'])
            ->when(in_array($status, ['pending', 'approved', 'rejected'], true), fn ($query) => $query->where('status', $status))
            ->when($q !== '', fn ($query) => $query->where('body', 'like', "%{$q}%"))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = [
            'all' => CourseComment::count(),
            'pending' => CourseComment::where('status', CommentStatus::Pending)->count(),
            'approved' => CourseComment::where('status', CommentStatus::Approved)->count(),
            'rejected' => CourseComment::where('status', CommentStatus::Rejected)->count(),
        ];

        return view('admin.comments.index', compact('comments', 'q', 'status', 'counts'));
    }

    /** تأیید نظر */
    public function approve(Request $request): RedirectResponse
    {
        $data = $request->validate(['comment_id' => ['required', 'exists:course_comments,id']]);

        $comment = CourseComment::findOrFail($data['comment_id']);
        $comment->update([
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        return back()->with('status', 'نظر تأیید و منتشر شد.');
    }

    /** رد نظر */
    public function reject(Request $request): RedirectResponse
    {
        $data = $request->validate(['comment_id' => ['required', 'exists:course_comments,id']]);

        $comment = CourseComment::findOrFail($data['comment_id']);
        $comment->update([
            'status' => CommentStatus::Rejected,
            'approved_at' => null,
        ]);

        return back()->with('status', 'نظر رد شد.');
    }

    /**
     * پاسخ مدیریت به یک نظر
     * پاسخ مدیر به‌صورت خودکار تأییدشده ثبت می‌شود.
     */
    public function reply(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'comment_id' => ['required', 'exists:course_comments,id'],
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ], [
            'body.required' => 'متن پاسخ الزامی است.',
        ]);

        $comment = CourseComment::with('course')->findOrFail($data['comment_id']);

        $comment->replies()->create([
            'course_id' => $comment->course_id,
            'user_id' => $request->user()->id,
            'parent_id' => $comment->id,
            'body' => $data['body'],
            'status' => CommentStatus::Approved,
            'approved_at' => now(),
        ]);

        return back()->with('status', 'پاسخ شما ثبت شد.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate(['comment_id' => ['required', 'exists:course_comments,id']]);

        CourseComment::findOrFail($data['comment_id'])->delete();

        return back()->with('status', 'نظر حذف شد.');
    }
}
