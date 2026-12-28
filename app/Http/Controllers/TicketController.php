<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use App\Services\Audit;
use App\Services\DiscordWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Auth::user()->tickets()->latest('last_reply_at')->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create(Request $request)
    {
        $services = Auth::user()->services()->get();
        $prefillDept = $request->query('department', 'Technical');
        $prefillSubject = $request->query('subject', '');
        return view('tickets.create', compact('services', 'prefillDept', 'prefillSubject'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'subject' => 'required|string|max:180',
            'department' => 'required|in:Technical,Billing,Sales,Refund',
            'priority' => 'required|in:low,medium,high',
            'service_id' => 'nullable|exists:services,id',
            'message' => 'required|string|max:4000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,txt,log|max:5120',
        ]);

        $ticket = Ticket::create([
            'ticket_number' => 'MX-TKT-' . strtoupper(Str::random(6)),
            'user_id' => Auth::id(),
            'service_id' => $data['service_id'] ?? null,
            'subject' => $data['subject'],
            'department' => $data['department'],
            'priority' => $data['priority'],
            'status' => 'open',
            'last_reply_at' => now(),
        ]);

        $attPath = null;
        $attName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attPath = $file->store('ticket_attachments', 'public');
            $attName = $file->getClientOriginalName();
        }

        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_staff' => false,
            'message' => $data['message'],
            'attachment_path' => $attPath,
            'attachment_name' => $attName,
        ]);

        Audit::log('ticket.created', $ticket->ticket_number, $ticket->subject);
        DiscordWebhook::send('New Support Ticket', "Ticket: **{$ticket->ticket_number}**\nDept: **{$ticket->department}** | Priority: **" . strtoupper($ticket->priority) . "**\nSubject: {$ticket->subject}");

        return redirect()->route('tickets.show', $ticket)->with('success', 'Support ticket opened!');
    }

    public function show(Ticket $ticket)
    {
        abort_unless($ticket->user_id === Auth::id() || Auth::user()->canManageSupport(), 403);
        $ticket->load(['user', 'service', 'replies.user']);
        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless($ticket->user_id === Auth::id() || Auth::user()->canManageSupport(), 403);
        $data = $request->validate([
            'message' => 'required|string|max:4000',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf,txt,log|max:5120',
        ]);

        $attPath = null;
        $attName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attPath = $file->store('ticket_attachments', 'public');
            $attName = $file->getClientOriginalName();
        }

        $isStaff = Auth::user()->canManageSupport() && $ticket->user_id !== Auth::id();
        TicketReply::create([
            'ticket_id' => $ticket->id,
            'user_id' => Auth::id(),
            'is_staff' => $isStaff,
            'message' => $data['message'],
            'attachment_path' => $attPath,
            'attachment_name' => $attName,
        ]);

        $ticket->update([
            'status' => $isStaff ? 'answered' : 'customer_reply',
            'last_reply_at' => now(),
        ]);

        return back()->with('success', 'Reply sent.');
    }

    public function close(Ticket $ticket)
    {
        abort_unless($ticket->user_id === Auth::id() || Auth::user()->canManageSupport(), 403);
        $ticket->update(['status' => 'closed']);
        return back()->with('success', 'Ticket closed.');
    }
}
