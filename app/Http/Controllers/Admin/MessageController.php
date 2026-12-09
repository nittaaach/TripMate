<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->input('filter', 'all');

        $conversations = Conversation::query()
            ->with(['customer', 'booking', 'latestMessage'])
            ->when($filter === 'unread', fn ($q) => $q->where('unread_admin_count', '>', 0))
            ->when(in_array($filter, ['booking', 'rental'], true), fn ($q) => $q->where('category', $filter))
            ->when($filter === 'resolved', fn ($q) => $q->where('status', 'resolved'))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('subject', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($u) => $u->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $activeConversation = null;
        if ($selectedId = $request->input('conversation')) {
            $activeConversation = Conversation::with(['customer', 'booking.vehicle', 'messages.sender'])->find($selectedId);
        } elseif ($conversations->isNotEmpty()) {
            $activeConversation = Conversation::with(['customer', 'booking.vehicle', 'messages.sender'])->find($conversations->first()->id);
        }

        if ($activeConversation && $activeConversation->unread_admin_count > 0) {
            $activeConversation->update(['unread_admin_count' => 0]);
            $activeConversation->messages()->where('sender_id', '!=', $request->user()->id)->update(['is_read' => true]);
        }

        $customers = User::where('role', UserRole::Customer)->orderBy('name')->limit(50)->get();
        $bookings = Booking::with('user')->latest()->limit(30)->get();

        return view('admin.messages.index', compact('conversations', 'activeConversation', 'filter', 'customers', 'bookings'));
    }

    public function storeConversation(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => ['required', 'exists:users,id'],
            'booking_id' => ['nullable', 'exists:bookings,id'],
            'category' => ['required', 'in:booking,rental,general'],
            'subject' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conversation = Conversation::create([
            'customer_id' => $validated['customer_id'],
            'booking_id' => $validated['booking_id'] ?? null,
            'category' => $validated['category'],
            'subject' => $validated['subject'] ?: 'Pesan Operasional TripMate',
            'status' => 'open',
            'unread_admin_count' => 0,
            'last_message_at' => now(),
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        return redirect()->route('admin.messages.index', ['conversation' => $conversation->id])
            ->with('success', 'Percakapan baru berhasil dikirim ke pelanggan.');
    }

    public function reply(Request $request, Conversation $conversation): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        $conversation->update([
            'last_message_at' => now(),
            'unread_admin_count' => 0,
            'status' => 'open',
        ]);

        return redirect()->route('admin.messages.index', ['conversation' => $conversation->id]);
    }

    public function resolve(Conversation $conversation): RedirectResponse
    {
        $conversation->update([
            'status' => $conversation->status === 'resolved' ? 'open' : 'resolved',
        ]);

        return back()->with('success', 'Status percakapan berhasil diperbarui.');
    }
}
