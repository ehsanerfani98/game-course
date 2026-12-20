<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DownloadLog;
use Illuminate\View\View;

class DownloadLogController extends Controller
{
    public function index(): View
    {
        $logs = DownloadLog::with(['user', 'file.course', 'course'])
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.downloads.index', compact('logs'));
    }
}
