<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = Course::published()
            ->withCount('files')
            ->orderBy('sort')
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        $stats = [
            'courses' => Course::published()->count(),
            'files' => \App\Models\CourseFile::count(),
            'users' => User::count(),
        ];

        return view('home', compact('courses', 'stats'));
    }
}
