<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessRequest;
use App\Models\BlogPost;
use App\Models\Course;
use App\Models\CourseComment;
use App\Models\DownloadLog;
use App\Models\DownloadPermission;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users' => User::where('role', 'user')->count(),
            'courses' => Course::count(),
            'pending_requests' => AccessRequest::where('status', 'pending')->count(),
            'open_tickets' => Ticket::where('status', '!=', 'closed')->count(),
            'active_permissions' => DownloadPermission::where('status', 'active')->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })->count(),
            'downloads_today' => DownloadLog::whereDate('created_at', today())->count(),
            'downloads_total' => DownloadLog::count(),
            'pending_comments' => CourseComment::where('status', 'pending')->count(),
            'blog_posts' => BlogPost::count(),
        ];

        $recentRequests = AccessRequest::with(['user', 'course'])->where('status', 'pending')->latest()->take(5)->get();

        $recentTickets = Ticket::with('user')->where('status', '!=', 'closed')->latest('last_reply_at')->take(5)->get();

        $recentComments = CourseComment::with(['user', 'course'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentDownloads = DownloadLog::with(['user', 'file', 'course'])->latest()->take(6)->get();

        return view('admin.dashboard', compact('stats', 'recentRequests', 'recentTickets', 'recentDownloads', 'recentComments'));
    }
}
