<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Conversation;
use App\Models\Order;
use App\Models\Setting;
use App\Models\Ticket;
use App\Models\TicketReport;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        $completedStatuses = ['buyer_confirmed', 'paid', 'transferred'];

        $totalUsers = User::count();
        $totalTickets = Ticket::availableForSale()->count();
        $completedOrders = Order::whereIn('status', $completedStatuses)->count();
        $reportedCount = TicketReport::count();

        $transactions = Order::with(['buyer', 'ticket.user'])
            ->whereIn('status', $completedStatuses)
            ->latest()
            ->paginate(10);

        $topSellers = DB::table('orders')
            ->join('tickets', 'orders.ticket_id', '=', 'tickets.id')
            ->join('users', 'tickets.user_id', '=', 'users.id')
            ->select(
                'users.name as seller_name',
                DB::raw('count(orders.id) as sales_count'),
                DB::raw('sum(orders.total_amount) as total_sales')
            )
            ->whereIn('orders.status', $completedStatuses)
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('sales_count')
            ->limit(5)
            ->get();

        $reportedTickets = TicketReport::with(['ticket.user', 'user', 'resolvedByUser'])
            ->latest()
            ->paginate(10);

        $reportedUsers = UserReport::with(['reportedUser', 'reporter', 'resolvedByUser', 'conversation'])
            ->latest()
            ->paginate(10);

        $tradePointsPerSale = (int) Setting::get('trade_points_per_sale', '1');
        $tradePointsPerPurchase = (int) Setting::get('trade_points_per_purchase', '1');

        return view('admin.dashboard', compact(
            'totalUsers', 'totalTickets', 'completedOrders', 'reportedCount',
            'transactions', 'topSellers', 'reportedTickets', 'reportedUsers',
            'tradePointsPerSale', 'tradePointsPerPurchase'
        ));
    }

    public function updateTradePoints(Request $request)
    {
        $request->validate([
            'trade_points_per_sale' => ['required', 'integer', 'min:0', 'max:100'],
            'trade_points_per_purchase' => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        Setting::set('trade_points_per_sale', $request->trade_points_per_sale);
        Setting::set('trade_points_per_purchase', $request->trade_points_per_purchase);

        return back()->with('success', 'Ticaret puanı ayarları güncellendi.');
    }

    public function resolveReport(Request $request, TicketReport $report)
    {
        $request->validate([
            'decision' => ['required', 'in:valid,invalid'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $report->update([
            'status' => $request->decision === 'valid' ? TicketReport::STATUS_RESOLVED_VALID : TicketReport::STATUS_RESOLVED_INVALID,
            'resolved_at' => now(),
            'resolved_by' => $request->user()->id,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Şikayet çözümlendi.');
    }

    public function resolveUserReport(Request $request, UserReport $report)
    {
        $request->validate([
            'decision' => ['required', 'in:valid,invalid'],
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $report->update([
            'status' => $request->decision === 'valid' ? UserReport::STATUS_RESOLVED_VALID : UserReport::STATUS_RESOLVED_INVALID,
            'resolved_at' => now(),
            'resolved_by' => $request->user()->id,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Kullanıcı şikayeti çözümlendi.');
    }

    public function usersIndex(Request $request)
    {
        $users = User::query()
            ->when($request->q, fn ($q) => $q->where('name', 'like', '%' . $request->q . '%')->orWhere('email', 'like', '%' . $request->q . '%'))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();
        return view('admin.users.index', compact('users'));
    }

    public function banUser(Request $request, User $user)
    {
        if ($user->role === 'admin') {
            return back()->with('error', 'Admin kullanıcı banlanamaz.');
        }
        $request->validate([
            'ban_days' => ['required', 'integer', 'in:0,1,7,30'],
            'ban_reason' => ['required', 'string', 'max:500'],
        ]);
        $bannedAt = now();
        $bannedUntil = (int) $request->ban_days === 0
            ? null
            : $bannedAt->copy()->addDays((int) $request->ban_days);
        $user->update([
            'banned_at' => $bannedAt,
            'banned_until' => $bannedUntil,
            'ban_reason' => $request->ban_reason,
        ]);
        $msg = $bannedUntil
            ? $user->name . ' kullanıcısı ' . $request->ban_days . ' gün süreyle banlandı.'
            : $user->name . ' kullanıcısı sınırsız banlandı.';
        return back()->with('success', $msg);
    }

    public function unbanUser(User $user)
    {
        $user->update(['banned_at' => null, 'banned_until' => null, 'ban_reason' => null]);
        return back()->with('success', $user->name . ' kullanıcısının yasağı kaldırıldı.');
    }

    public function deductPoints(Request $request, User $user)
    {
        $request->validate([
            'points' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);
        $current = (int) ($user->trade_score ?? 0);
        $newScore = max(0, $current - $request->points);
        $user->update(['trade_score' => $newScore]);
        return back()->with('success', $user->name . ' kullanıcısından ' . $request->points . ' puan düşüldü. Yeni puan: ' . $newScore);
    }

    public function conversationsIndex()
    {
        $conversations = Conversation::with(['ticket.user', 'buyer'])
            ->withCount('messages')
            ->latest()
            ->paginate(20);
        return view('admin.conversations.index', compact('conversations'));
    }

    public function conversationShow(Conversation $conversation)
    {
        $conversation->load(['ticket.user', 'buyer', 'messages.user']);
        $messages = $conversation->messages()->with('user')->orderBy('created_at')->get();
        return view('admin.conversations.show', compact('conversation', 'messages'));
    }

    /**
     * İl bazında satıştaki bilet sayıları – Türkiye haritası sayfası.
     */
    public function ticketsMap()
    {
        $countsByCity = Ticket::query()
            ->availableForSale()
            ->whereNotNull('city')
            ->selectRaw('city, count(*) as count')
            ->groupBy('city')
            ->pluck('count', 'city')
            ->all();

        $allCities = config('turkey_cities', []);
        $cityCounts = [];
        foreach ($allCities as $city) {
            $cityCounts[$city] = (int) ($countsByCity[$city] ?? 0);
        }
        arsort($cityCounts);
        $totalOnSale = array_sum($cityCounts);

        return view('admin.map', compact('cityCounts', 'totalOnSale'));
    }

    /**
     * İl seçilmişse o ile ait satıştaki biletleri listele; yoksa tümünü.
     */
    public function ticketsByCity(Request $request)
    {
        $tickets = Ticket::query()
            ->with(['user', 'category'])
            ->availableForSale()
            ->when($request->filled('city'), fn ($q) => $q->where('city', $request->city))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $cities = config('turkey_cities', []);
        $selectedCity = $request->city;

        return view('admin.tickets.index', compact('tickets', 'cities', 'selectedCity'));
    }

    public function categoriesIndex()
    {
        $categories = Category::withCount('tickets')->orderBy('name')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
        ]);

        Category::create(['name' => $request->name]);
        return back()->with('success', 'Kategori eklendi.');
    }

    public function destroyCategory(Category $category)
    {
        if ($category->tickets()->exists()) {
            return back()->with('error', 'Bu kategoriye ait biletler var. Önce biletleri başka kategoriye taşıyın veya silin.');
        }
        $category->delete();
        return back()->with('success', 'Kategori silindi.');
    }
}
