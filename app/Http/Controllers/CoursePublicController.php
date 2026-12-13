<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\View\View;

class CoursePublicController extends Controller
{
    public function index(): View
    {
        $courses = Course::published()
            ->withCount('files')
            ->orderBy('sort')
            ->orderByDesc('created_at')
            ->paginate(9)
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

        return view('courses.show', compact('course', 'permission', 'latestRequest'));
    }
}
