<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::query()
            ->where('customer_id', $user->id)
            ->with(['booking.vehicle', 'latestMessage'])
            ->withCount([
                'messages as unread_customer_count' => fn ($q) => $q
                    ->where('sender_id', '!=', $user->id)
                    ->where('is_read', false),
            ])
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = $request->input('search');
                $q->where(function ($sub) use ($search) {
                    $sub->where('subject', 'like', "%{$search}%")
                        ->orWhereHas('booking', fn ($b) => $b->where('booking_code', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $activeConversation = null;
        if ($selectedId = $request->input('conversation')) {
            $activeConversation = Conversation::with(['booking.vehicle', 'messages.sender'])->findOrFail($selectedId);
            abort_unless($activeConversation->customer_id === $user->id, 403);
        } elseif ($conversations->isNotEmpty()) {
            $activeConversation = Conversation::with(['booking.vehicle', 'messages.sender'])->find($conversations->first()->id);
        }

        if ($activeConversation) {
            $activeConversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        $bookings = $user->bookings()->with('vehicle')->latest()->limit(20)->get();

        return view('customer.messages.index', compact('conversations', 'activeConversation', 'bookings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'booking_id' => [
                'nullable',
                Rule::exists('bookings', 'id')->where(fn ($q) => $q->where('user_id', $user->id)),
            ],
            'category' => ['required', 'in:booking,rental,general'],
            'subject' => ['nullable', 'string', 'max:160'],
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Isi pesan wajib ditulis.',
        ]);

        $conversation = Conversation::create([
            'customer_id' => $user->id,
            'booking_id' => $validated['booking_id'] ?? null,
            'category' => $validated['category'],
            'subject' => $validated['subject'] ?: 'Pertanyaan Pelanggan',
            'status' => 'open',
            'unread_admin_count' => 1,
            'last_message_at' => now(),
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        return redirect()->route('customer.messages.index', ['conversation' => $conversation->id])
            ->with('success', 'Pesan berhasil dikirim ke tim operasional TripMate.');
    }

    public function reply(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();
        abort_unless($conversation->customer_id === $user->id, 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Balasan pesan tidak boleh kosong.',
        ]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => $validated['body'],
            'is_read' => false,
        ]);

        $conversation->increment('unread_admin_count');
        $conversation->update([
            'last_message_at' => now(),
            'status' => 'open',
        ]);

        return redirect()->route('customer.messages.index', ['conversation' => $conversation->id]);
    }
}
