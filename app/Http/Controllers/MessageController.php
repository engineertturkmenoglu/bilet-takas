<?php

namespace App\Http\Controllers;

use App\Mail\NewMessageNotification;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Ticket;
use App\Models\UserReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    /**
     * Okunmamış mesaj sayısı (nav badge anlık güncelleme için).
     */
    public function unreadCount(Request $request)
    {
        $user = $request->user();
        $count = Message::whereNull('read_at')
            ->where('user_id', '!=', $user->id)
            ->whereHas('conversation', function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                    ->orWhereIn('ticket_id', $user->tickets()->pluck('id'));
            })
            ->count();

        return response()->json(['count' => (int) $count]);
    }

    public function index()
    {
        $user = auth()->user();
        $conversations = Conversation::with(['ticket.user', 'buyer', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                    ->orWhereIn('ticket_id', $user->tickets()->pluck('id'));
            })
            ->withCount(['messages as unread_count' => function ($q) use ($user) {
                $q->whereNull('read_at')->where('user_id', '!=', $user->id);
            }])
            ->orderByDesc('updated_at')
            ->get();

        return view('messages.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        $user = auth()->user();
        $sellerId = $conversation->ticket->user_id;
        if ($user->id !== $conversation->buyer_id && $user->id !== $sellerId) {
            abort(403);
        }
        $conversation->load(['ticket', 'buyer', 'messages.user']);
        $conversation->messages()->where('user_id', '!=', $user->id)->update(['read_at' => now()]);

        $otherUser = $conversation->otherUser();
        $alreadyReportedUser = UserReport::where('reported_user_id', $otherUser->id)->where('reported_by', $user->id)->exists();

        return view('messages.show', compact('conversation', 'alreadyReportedUser'));
    }

    public function startOrGet(Request $request)
    {
        $request->validate(['ticket_id' => 'required|exists:tickets,id']);
        $ticket = Ticket::findOrFail($request->ticket_id);

        if ($ticket->user_id === $request->user()->id) {
            return back()->with('error', 'Kendi ilanınızla mesaj başlatamazsınız.');
        }
        if ($ticket->status !== 'available') {
            return back()->with('error', 'Bu bilet artık satışta değil.');
        }

        $conversation = Conversation::firstOrCreate(
            ['ticket_id' => $ticket->id, 'buyer_id' => $request->user()->id]
        );

        return redirect()->route('messages.show', $conversation);
    }

    public function send(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        $sellerId = $conversation->ticket->user_id;
        if ($user->id !== $conversation->buyer_id && $user->id !== $sellerId) {
            abort(403);
        }

        $request->validate(['body' => 'required|string|max:2000']);

        $message = $conversation->messages()->create([
            'user_id' => $user->id,
            'body' => $request->body,
        ]);

        $recipient = $conversation->otherUser();
        if ($recipient->id !== $user->id) {
            try {
                Mail::to($recipient->email)->send(new NewMessageNotification($user, $recipient, $message->body, $conversation));
            } catch (\Throwable $e) {
                // Log but don't fail the request
                report($e);
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => [
                    'id' => $message->id,
                    'body' => $message->body,
                    'created_at' => $message->created_at->format('d.m.Y H:i'),
                    'user_id' => $message->user_id,
                    'read_at' => null,
                ],
            ]);
        }

        return redirect()->route('messages.show', $conversation);
    }

    /**
     * Yeni mesajları döndür (polling için – sayfa yenilemeden anında mesaj).
     */
    public function updates(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        $sellerId = $conversation->ticket->user_id;
        if ($user->id !== $conversation->buyer_id && $user->id !== $sellerId) {
            abort(403);
        }

        $afterId = (int) $request->get('after', 0);
        $messages = $conversation->messages()
            ->where('id', '>', $afterId)
            ->orderBy('id')
            ->get()
            ->map(fn (Message $m) => [
                'id' => $m->id,
                'body' => $m->body,
                'created_at' => $m->created_at->format('d.m.Y H:i'),
                'user_id' => $m->user_id,
                'read_at' => $m->read_at?->format('d.m.Y H:i'),
            ]);

        $readMessageIds = $conversation->messages()
            ->where('user_id', $user->id)
            ->whereNotNull('read_at')
            ->pluck('id')
            ->toArray();

        $typingKey = 'typing:conv:' . $conversation->id;
        $typing = Cache::get($typingKey);
        $otherUser = $conversation->otherUser();
        $typingNow = $typing && (int) ($typing['user_id'] ?? 0) !== $user->id && (($typing['updated_at'] ?? 0) > now()->subSeconds(5)->timestamp);

        return response()->json([
            'messages' => $messages,
            'read_message_ids' => $readMessageIds,
            'typing' => $typingNow,
            'typing_user_name' => $typingNow ? $otherUser->name : null,
        ]);
    }

    /**
     * "Yazıyor" göstergesi – kullanıcı yazarken bu endpoint çağrılır.
     */
    public function typing(Request $request, Conversation $conversation)
    {
        $user = $request->user();
        $sellerId = $conversation->ticket->user_id;
        if ($user->id !== $conversation->buyer_id && $user->id !== $sellerId) {
            abort(403);
        }

        Cache::put('typing:conv:' . $conversation->id, [
            'user_id' => $user->id,
            'updated_at' => now()->timestamp,
        ], 5);

        return response()->json(['ok' => true]);
    }
}
