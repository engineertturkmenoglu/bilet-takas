<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketReport;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        // Sadece satıştaki biletler: etkinlik tarihi geçmemiş, satılmamış
        $query = Ticket::availableForSale()->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qry) use ($q) {
                $qry->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }
        if ($request->filled('price_min')) {
            $query->where('price', '>=', (float) $request->price_min);
        }
        if ($request->filled('price_max')) {
            $query->where('price', '<=', (float) $request->price_max);
        }
        if ($request->filled('event_from')) {
            $query->whereDate('event_date', '>=', $request->event_from);
        }
        if ($request->filled('event_to')) {
            $query->whereDate('event_date', '<=', $request->event_to);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $tickets = $query->with('category')->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();
        $cities = config('turkey_cities', []);
        return view('tickets.index', compact('tickets', 'categories', 'cities'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();
        $cities = config('turkey_cities', []);
        return view('tickets.create', compact('categories', 'cities'));
    }

    /**
     * Misafir: Adım 1 – Bilet bilgilerini session'a kaydet, adım 2'ye yönlendir.
     */
    public function storeStep1(Request $request): RedirectResponse
    {
        $ticketRules = [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string',
            'city' => ['required', 'string', Rule::in(config('turkey_cities', []))],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        $validated = $request->validate($ticketRules);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('tickets', 'public');
        }

        session(['ticket_draft' => $validated]);

        return redirect()->route('tickets.create.step2');
    }

    /**
     * Misafir: Adım 2 – Hesap bilgileri formu (session'da bilet taslağı olmalı).
     */
    public function createStep2(Request $request): View|RedirectResponse
    {
        if (! session('ticket_draft')) {
            return redirect()->route('tickets.create')->with('info', 'Önce bilet bilgilerini doldurun.');
        }

        return view('tickets.create-step2');
    }

    public function store(Request $request): RedirectResponse
    {
        $cities = config('turkey_cities', []);
        $ticketRules = [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'location' => 'required|string',
            'city' => ['required', 'string', Rule::in($cities)],
            'event_date' => ['required', 'date', 'after_or_equal:today'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];

        if (Auth::check()) {
            $validated = $request->validate($ticketRules);
            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('tickets', 'public');
            }
            $request->user()->tickets()->create($validated);
            return redirect()->route('tickets.index')->with('success', 'Bilet başarıyla satışa çıkarıldı.');
        }

        // Misafir: adım 2 – session'daki bilet taslağı + hesap bilgileri
        $draft = session('ticket_draft');
        if (! $draft) {
            return redirect()->route('tickets.create')->with('error', 'Bilet bilgileri bulunamadı. Lütfen baştan doldurun.');
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        event(new Registered($user));
        Auth::login($user);

        $user->tickets()->create($draft);
        $request->session()->forget('ticket_draft');

        return redirect()->route('tickets.index')->with('success', 'Hesabınız oluşturuldu ve biletiniz satışa çıkarıldı.');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load(['category', 'conversations.buyer', 'reports.user', 'reports.resolvedByUser']);
        return view('tickets.show', compact('ticket'));
    }

    public function destroy(Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }
        if ($ticket->status !== 'available') {
            return back()->with('error', 'Satılmış bir bilet silinemez.');
        }
        $ticket->delete();
        return redirect()->route('dashboard')->with('success', 'Bilet yayından kaldırıldı.');
    }

    /**
     * Bilet satan kişi "Satıldı" işaretler ve kime sattığını seçer (Letgo tarzı).
     */
    public function markAsSold(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id !== Auth::id()) {
            abort(403);
        }
        if ($ticket->status !== 'available') {
            return back()->with('error', 'Bu bilet zaten satıldı veya satışta değil.');
        }

        $buyerId = $request->input('buyer_id');
        $soldToUserId = null;
        if ($buyerId !== null && $buyerId !== '') {
            $validBuyer = $ticket->conversations()->where('buyer_id', $buyerId)->exists();
            if (!$validBuyer) {
                return back()->with('error', 'Seçilen alıcı bu bilet için mesajlaşanlardan biri olmalı.');
            }
            $soldToUserId = (int) $buyerId;

            Order::updateOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'buyer_id' => $soldToUserId,
                    'total_amount' => $ticket->price,
                    'commission_amount' => 0,
                    'status' => 'pending_buyer_confirm',
                ]
            );
        }

        $ticket->update(['status' => 'sold', 'sold_to_user_id' => $soldToUserId]);
        return back()->with('success', 'Bilet "Satıldı" olarak işaretlendi. Seçtiğiniz alıcıya onay sorulacak.');
    }

    /**
     * İlanı şikayet et (raporlama).
     */
    public function report(Request $request, Ticket $ticket)
    {
        if ($ticket->user_id === Auth::id()) {
            return back()->with('error', 'Kendi ilanınızı şikayet edemezsiniz.');
        }

        $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        TicketReport::updateOrCreate(
            ['ticket_id' => $ticket->id, 'user_id' => Auth::id()],
            [
                'reason' => $request->input('reason'),
                'status' => TicketReport::STATUS_PENDING,
                'resolved_at' => null,
                'resolved_by' => null,
                'admin_note' => null,
            ]
        );

        return back()->with('success', 'Şikayetiniz alındı. İnceleme yapılacaktır.');
    }
}
