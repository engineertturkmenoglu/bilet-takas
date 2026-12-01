<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Üyeler listesi – profillere gitmek için.
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->withCount(['tickets', 'orders'])
            ->orderBy('name');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }

        $users = $query->paginate(24)->withQueryString();

        return view('users.index', compact('users'));
    }

    /**
     * Herkese açık kullanıcı profili: satışa çıkardığı / aldığı biletler, etkinlik geçmişi.
     */
    public function show(User $user)
    {

        $ticketsListed = $user->tickets()
            ->with('soldTo')
            ->latest()
            ->get();

        $ticketsSoldCount = $user->tickets()->where('status', 'sold')->count();
        $ticketsAvailableCount = $user->tickets()->where('status', 'available')->count();

        $availableTickets = $user->tickets()
            ->where('status', 'available')
            ->whereNull('sold_to_user_id')
            ->orderBy('title')
            ->get();

        $purchases = $user->orders()
            ->whereIn('status', ['buyer_confirmed', 'paid', 'transferred'])
            ->with('ticket')
            ->latest()
            ->get();

        return view('users.show', compact(
            'user',
            'ticketsListed',
            'ticketsSoldCount',
            'ticketsAvailableCount',
            'availableTickets',
            'purchases'
        ));
    }

    /**
     * Profilden mesaj at: ilan seçip sohbet başlatır veya tek ilan varsa doğrudan yönlendirir.
     */
    public function message(Request $request, User $user)
    {
        $me = $request->user();
        if ($user->id === $me->id) {
            return redirect()->route('users.show', $user)->with('error', 'Kendinize mesaj gönderemezsiniz.');
        }

        $availableTickets = $user->tickets()
            ->where('status', 'available')
            ->whereNull('sold_to_user_id')
            ->orderBy('title')
            ->get();

        if ($availableTickets->isEmpty()) {
            return redirect()->route('users.show', $user)->with('error', 'Bu kullanıcının şu an satışta ilanı yok.');
        }

        $ticketId = $request->get('ticket_id');

        if ($ticketId) {
            $ticket = $availableTickets->firstWhere('id', (int) $ticketId);
            if (! $ticket) {
                return redirect()->route('users.show', $user)->with('error', 'Geçersiz ilan.');
            }
            $conversation = Conversation::firstOrCreate(
                ['ticket_id' => $ticket->id, 'buyer_id' => $me->id]
            );
            return redirect()->route('messages.show', $conversation);
        }

        if ($availableTickets->count() === 1) {
            $conversation = Conversation::firstOrCreate(
                ['ticket_id' => $availableTickets->first()->id, 'buyer_id' => $me->id]
            );
            return redirect()->route('messages.show', $conversation);
        }

        return view('users.message', compact('user', 'availableTickets'));
    }

    /**
     * Kullanıcıyı şikayet et (mesajlar vb. yerinden).
     */
    public function report(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Kendinizi şikayet edemezsiniz.');
        }

        $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
            'conversation_id' => ['nullable', 'integer', 'exists:conversations,id'],
        ]);

        UserReport::updateOrCreate(
            ['reported_user_id' => $user->id, 'reported_by' => $request->user()->id],
            [
                'reason' => $request->input('reason'),
                'conversation_id' => $request->input('conversation_id'),
                'status' => UserReport::STATUS_PENDING,
                'resolved_at' => null,
                'resolved_by' => null,
                'admin_note' => null,
            ]
        );

        return back()->with('success', 'Şikayetiniz alındı. İnceleme yapılacaktır.');
    }
}
