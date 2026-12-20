<?php

namespace App\Http\Controllers;

use App\Models\AccessRequest;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * نمایش تصاویر خصوصی (پیوست تیکت و رسید واریز) بدون نمایش مستقیم از هاست
 */
class AttachmentController extends Controller
{
    /** پیوست تیکت — فقط صاحب تیکت یا ادمین */
    public function ticketAttachment(Request $request, TicketMessage $message): Response
    {
        abort_unless(
            $message->ticket->user_id === $request->user()->id || $request->user()->isAdmin(),
            403
        );

        abort_if(! $message->attachment_path || str_contains($message->attachment_path, '..'), 404, 'پیوستی برای این پیام ثبت نشده است.');

        abort_unless(Storage::disk('local')->exists($message->attachment_path), 404, 'فایل یافت نشد.');

        return Storage::disk('local')->response($message->attachment_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
        ]);
    }

    /** رسید واریز — فقط ادمین */
    public function receipt(Request $request, AccessRequest $accessRequest): Response
    {
        abort_unless($request->user()->isAdmin(), 403);

        abort_if(! $accessRequest->receipt_path || str_contains($accessRequest->receipt_path, '..'), 404, 'رسیدی برای این درخواست ثبت نشده است.');

        abort_unless(Storage::disk('local')->exists($accessRequest->receipt_path), 404, 'فایل یافت نشد.');

        return Storage::disk('local')->response($accessRequest->receipt_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, no-cache, must-revalidate',
        ]);
    }
}
