<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'active');

        $tickets = Ticket::with('user')
            ->withCount('messages')
            ->when($status === 'active', fn ($q) => $q->where('status', '!=', TicketStatus::Closed))
            ->when(in_array($status, ['open', 'answered', 'closed']), fn ($q) => $q->where('status', $status))
            // ترتیب وضعیت‌ها: باز، پاسخ‌داده، بسته (سازگار با MySQL و SQLite)
            ->orderByRaw("CASE status WHEN 'open' THEN 0 WHEN 'answered' THEN 1 ELSE 2 END")
            ->latest('last_reply_at')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'active' => Ticket::where('status', '!=', 'closed')->count(),
            'open' => Ticket::where('status', 'open')->count(),
            'answered' => Ticket::where('status', 'answered')->count(),
            'closed' => Ticket::where('status', 'closed')->count(),
        ];

        return view('admin.tickets.index', compact('tickets', 'status', 'counts'));
    }

    public function show(Ticket $ticket): View
    {
        $ticket->load('messages.user');

        return view('admin.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket): RedirectResponse
    {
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
            'user_id' => $request->user()->id,
            'is_staff' => true,
            'body' => $data['body'],
            'attachment_path' => $request->hasFile('attachment')
                ? $request->file('attachment')->store('tickets', 'local')
                : null,
        ]);

        $ticket->update([
            'status' => TicketStatus::Answered,
            'last_reply_at' => now(),
        ]);

        return back()->with('status', 'پاسخ ثبت شد.');
    }

    /** تغییر وضعیت تیکت (open | answered | closed) */
    public function status(Request $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:open,answered,closed'],
        ]);

        $ticket->update(['status' => TicketStatus::from($data['status'])]);

        return back()->with('status', 'وضعیت تیکت تغییر کرد.');
    }
}
