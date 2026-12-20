<?php

namespace App\Http\Controllers;

use App\Enums\CommentStatus;
use App\Models\Course;
use App\Models\CourseComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoursePublicController extends Controller
{
    public function index(): View
    {
        $courses = Course::published()
            ->withCount('files')
            ->orderBy('sort')
            ->orderByDesc('created_at')
            ->paginate(8)
            ->withQueryString();

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course): View
    {
        abort_unless($course->status->value === 'published', 404);

        $course->loadCount('files');

        $permission = null;
        $latestRequest = null;

        if (auth()->check()) {
            $permission = auth()->user()->permissions()->where('course_id', $course->id)->first();
            $latestRequest = auth()->user()->accessRequests()->where('course_id', $course->id)->latest()->first();
        }

        // نظرهای تأییدشده + نظرهای خود کاربر (در انتظار تأیید) — پاسخ‌ها یک‌سطح داخل
        $commentsQuery = CourseComment::query()
            ->whereNull('parent_id')
            ->where(function ($query) {
                $query->where('status', CommentStatus::Approved->value)
                    ->when(auth()->check(), fn ($q) => $q->orWhere(fn ($qq) => $qq
                        ->where('user_id', auth()->id())
                        ->whereIn('status', [CommentStatus::Pending->value, CommentStatus::Rejected->value])));
            })
            ->with([
                'user',
                'replies' => function ($query) {
                    $query->where(function ($qq) {
                        $qq->where('status', CommentStatus::Approved->value)
                            ->when(auth()->check(), fn ($q) => $q->orWhere(fn ($qqq) => $qqq
                                ->where('user_id', auth()->id())
                                ->whereIn('status', [CommentStatus::Pending->value, CommentStatus::Rejected->value])));
                    })->with('user');
                },
            ]);

        $comments = (clone $commentsQuery)->orderByDesc('created_at')->paginate(10)->withQueryString();

        // برای شماره‌گذاری پیوسته صفحه‌بندی: هر نظر شماره کل تأییدشده‌ها را دارد
        $approvedTotal = CourseComment::whereNull('parent_id')
            ->where('course_id', $course->id)
            ->where('status', CommentStatus::Approved->value)
            ->count();

        return view('courses.show', compact('course', 'permission', 'latestRequest', 'comments', 'approvedTotal'));
    }

    /** ثبت نظر کاربر وارد شده روی یک دوره (پس از تأیید مدیر نمایش داده می‌شود) */
    public function storeComment(Request $request, Course $course): RedirectResponse
    {
        abort_unless($course->status->value === 'published', 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'body.required' => 'متن نظر الزامی است.',
            'body.min' => 'متن نظر باید حداقل ۳ کاراکتر باشد.',
            'body.max' => 'متن نظر حداکثر ۲۰۰۰ کاراکتر است.',
        ]);

        $parentId = null;

        if ($request->filled('parent_id')) {
            // پاسخ کاربر فقط به یکی از نظرهای تأییدشده همین دوره ممکن است
            $parentId = CourseComment::approved()
                ->where('course_id', $course->id)
                ->whereNull('parent_id')
                ->where('id', $request->input('parent_id'))
                ->value('id');
        }

        CourseComment::create([
            'course_id' => $course->id,
            'user_id' => $request->user()->id,
            'parent_id' => $parentId,
            'body' => $data['body'],
            'status' => CommentStatus::Pending,
        ]);

        return back()->with('status', 'نظر شما ثبت شد و پس از تأیید مدیر نمایش داده می‌شود.');
    }
}
