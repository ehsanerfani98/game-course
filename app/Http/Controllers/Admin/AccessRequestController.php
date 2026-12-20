<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\RequestStatus;
use App\Models\AccessRequest;
use App\Models\Course;
use App\Models\User;
use App\Services\DownloadService;
use App\Services\Sms\IppanelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccessRequestController extends Controller
{
    public function __construct(
        private readonly DownloadService $downloads,
        private readonly IppanelService $sms,
    ) {}

    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $requests = AccessRequest::with(['user', 'course'])
            ->when(in_array($status, ['pending', 'approved', 'rejected']), fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => AccessRequest::count(),
            'pending' => AccessRequest::where('status', 'pending')->count(),
            'approved' => AccessRequest::where('status', 'approved')->count(),
            'rejected' => AccessRequest::where('status', 'rejected')->count(),
        ];

        $courses = Course::orderBy('title')->get();

        return view('admin.requests.index', compact('requests', 'status', 'counts', 'courses'));
    }

    /** تأیید درخواست + صدور مجوز دانلود */
    public function approve(Request $request, AccessRequest $accessRequest): RedirectResponse
    {
        abort_if($accessRequest->status !== RequestStatus::Pending, 422, 'این درخواست قبلاً بررسی شده است.');

        $data = $request->validate([
            'days' => ['nullable', 'integer', 'min:0', 'max:3650'],
            'max_downloads' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $accessRequest->user;
        $course = $accessRequest->course;

        $this->downloads->issue(
            $user,
            $course,
            $data['days'],
            $data['max_downloads'],
            $data['admin_note'] ?: null,
            $request->user()
        );

        $accessRequest->update([
            'status' => RequestStatus::Approved,
            'admin_note' => $data['admin_note'] ?? null,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        if ($request->boolean('notify_sms')) {
            $this->sms->notifyAccessGranted($user->mobile, $user->displayName(), $course->title);
        }

        return back()->with('status', "درخواست تأیید و مجوز «{$course->title}» برای {$user->displayName()} صادر شد.");
    }

    public function reject(Request $request, AccessRequest $accessRequest): RedirectResponse
    {
        abort_if($accessRequest->status !== RequestStatus::Pending, 422, 'این درخواست قبلاً بررسی شده است.');

        $data = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $accessRequest->update([
            'status' => RequestStatus::Rejected,
            'admin_note' => $data['admin_note'] ?? null,
            'handled_by' => $request->user()->id,
            'handled_at' => now(),
        ]);

        return back()->with('status', 'درخواست رد شد.');
    }
}
