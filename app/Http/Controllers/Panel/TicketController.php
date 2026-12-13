<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = auth()->user()->tickets()->latest()->withCount('messages')->paginate(10)->withQueryString();

        return view('panel.tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket): View
    {
        $this->authorizeTicket($ticket);

        $ticket->load('messages.user');

        return view('panel.tickets.show', compact('ticket'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:200'],
            'priority' => ['required', 'in:'.implode(',', array_column(TicketPriority::cases(), 'value'))],
            'body' => ['required', 'string', 'min:5', 'max:5000'],
            // پیوست تصویری تیکت
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ], [
            'attachment.image' => 'فایل پیوست باید تصویر باشد.',
            'attachment.mimes' => 'تصویر پیوست می‌تواند JPG، PNG، WebP یا GIF باشد.',
            'attachment.max' => 'حجم تصویر پیوست حداکثر ۴ مگابایت است.',
        ]);

        $ticket = Ticket::create([
            'user_id' => auth()->id(),
            'subject' => $data['subject'],
            'priority' => $data['priority'],
            'status' => TicketStatus::Open,
            'last_reply_at' => now(),
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'is_staff' => false,
            'body' => $data['body'],
            'attachment_path' => $this->storeAttachment($request),
        ]);

        return redirect()->route('panel.tickets.show', $ticket)->with('status', 'تیکت شما ثبت شد.');
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
        $this->authorizeTicket($ticket);

        abort_if($ticket->status === TicketStatus::Closed, 422, 'این تیکت بسته شده است.');

        $data = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
            'attachment' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:4096'],
        ], [
            'attachment.image' => 'فایل پیوست باید تصویر باشد.',
            'attachment.mimes' => 'تصویر پیوست می‌تواند JPG، PNG، WebP یا GIF باشد.',
            'attachment.max' => 'حجم تصویر پیوست حداکثر ۴ مگابایت است.',
        ]);

        TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'is_staff' => false,
            'body' => $data['body'],
            'attachment_path' => $this->storeAttachment($request),
        ]);

        $ticket->update([
            'status' => TicketStatus::Open,
            'last_reply_at' => now(),
        ]);

        return back()->with('status', 'پاسخ شما ثبت شد.');
    }

    public function close(Ticket $ticket): RedirectResponse
    {
        $this->authorizeTicket($ticket);

        $ticket->update(['status' => TicketStatus::Closed]);

        return back()->with('status', 'تیکت بسته شد.');
    }

    private function authorizeTicket(Ticket $ticket): void
    {
        abort_unless($ticket->user_id === auth()->id() || auth()->user()->isAdmin(), 403);
    }

    /** ذخیره تصویر پیوست در مسیر خصوصی هاست */
    private function storeAttachment(Request $request): ?string
    {
        if (! $request->hasFile('attachment')) {
            return null;
        }

        return $request->file('attachment')->store('tickets', 'local');
    }
}
