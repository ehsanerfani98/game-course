<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $permissions = $user->permissions()->with('course')->orderBy('expires_at')->get();

        $activePermissions = $permissions->filter->isUsable();

        $stats = [
            'active_courses' => $activePermissions->count(),
            // سهمیه دانلود برای هر فایل جدا محاسبه می‌شود؛ اینجا مجموع دانلودهای انجام‌شده نمایش داده می‌شود
            'total_downloads' => $activePermissions->sum('used_downloads'),
            'open_tickets' => $user->tickets()->where('status', '!=', 'closed')->count(),
            'pending_requests' => $user->accessRequests()->where('status', 'pending')->count(),
        ];

        return view('panel.dashboard', compact('permissions', 'stats'));
    }
}
