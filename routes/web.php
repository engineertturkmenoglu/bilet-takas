<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PayoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function (\Illuminate\Http\Request $request) {
    $statsSold = \App\Models\Ticket::where('status', 'sold')->count();
    $statsAvailable = \App\Models\Ticket::availableForSale()->count();
    $statsUsers = \App\Models\User::count();
    $categories = \App\Models\Category::orderBy('name')->get();

    $ticketsQuery = \App\Models\Ticket::with('category')->availableForSale()->latest();
    if ($request->filled('category_id')) {
        $ticketsQuery->where('category_id', $request->category_id);
    }
    $tickets = $ticketsQuery->take(12)->get();

    return view('welcome', compact('statsSold', 'statsAvailable', 'statsUsers', 'tickets', 'categories'));
});

Route::get('/tickets/create', [App\Http\Controllers\TicketController::class, 'create'])->name('tickets.create');
Route::post('/tickets/create/step1', [App\Http\Controllers\TicketController::class, 'storeStep1'])->name('tickets.create.step1');
Route::get('/tickets/create/step2', [App\Http\Controllers\TicketController::class, 'createStep2'])->name('tickets.create.step2');
Route::post('/tickets', [App\Http\Controllers\TicketController::class, 'store'])->name('tickets.store');
Route::get('/tickets/{ticket}', [App\Http\Controllers\TicketController::class, 'show'])->name('tickets.show');
Route::get('/terms', function () {
    return view('terms');
})->name('terms');

Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/security-tips', function () {
    return view('security-tips');
})->name('security-tips');

Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('users.index')->middleware('auth');
Route::get('/users/{user}/message', [App\Http\Controllers\UserController::class, 'message'])->name('users.message')->middleware('auth');
Route::post('/users/{user}/report', [App\Http\Controllers\UserController::class, 'report'])->name('users.report')->middleware('auth');
Route::get('/users/{user}', [App\Http\Controllers\UserController::class, 'show'])->name('users.show');

Route::get('/dashboard', function () {
    $myTickets = Auth::user()->tickets()->with(['order.buyer', 'soldTo'])->latest()->get();
    $pendingConfirmations = \App\Models\Order::where('buyer_id', Auth::id())
        ->where('status', 'pending_buyer_confirm')
        ->with(['ticket.user'])
        ->latest()
        ->get();
    $myPurchasedTickets = \App\Models\Order::where('buyer_id', Auth::id())
        ->whereIn('status', ['buyer_confirmed', 'paid', 'transferred'])
        ->with('ticket')
        ->latest()
        ->get();
    return view('dashboard', compact('myTickets', 'pendingConfirmations', 'myPurchasedTickets'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/payout', [PayoutController::class, 'edit'])->name('payout.edit');
    Route::patch('/payout', [PayoutController::class, 'update'])->name('payout.update');

    Route::resource('tickets', \App\Http\Controllers\TicketController::class)->except(['show', 'create', 'store']);
    // Ödeme entegrasyonu devre dışı – Letgo tarzı
    // Route::get('/tickets/{ticket}/checkout', [App\Http\Controllers\OrderController::class, 'checkout'])->name('tickets.checkout');
    // Route::post('/tickets/{ticket}/purchase', [App\Http\Controllers\OrderController::class, 'store'])->name('tickets.purchase');

    Route::post('/tickets/{ticket}/mark-sold', [App\Http\Controllers\TicketController::class, 'markAsSold'])->name('tickets.mark-sold');
    Route::post('/tickets/{ticket}/report', [App\Http\Controllers\TicketController::class, 'report'])->name('tickets.report');

    Route::post('/orders/{order}/confirm-buyer', [App\Http\Controllers\OrderController::class, 'confirmPurchase'])->name('orders.confirm-buyer');
    Route::post('/orders/{order}/deny-buyer', [App\Http\Controllers\OrderController::class, 'denyPurchase'])->name('orders.deny-buyer');

    Route::get('/messages', [App\Http\Controllers\MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/unread-count', [App\Http\Controllers\MessageController::class, 'unreadCount'])->name('messages.unread-count');
    Route::get('/messages/conversation/{conversation}', [App\Http\Controllers\MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/conversation', [App\Http\Controllers\MessageController::class, 'startOrGet'])->name('messages.start');
    Route::post('/messages/conversation/{conversation}', [App\Http\Controllers\MessageController::class, 'send'])->name('messages.send');
    Route::get('/messages/conversation/{conversation}/updates', [App\Http\Controllers\MessageController::class, 'updates'])->name('messages.updates');
    Route::post('/messages/conversation/{conversation}/typing', [App\Http\Controllers\MessageController::class, 'typing'])->name('messages.typing');

    // Admin Routes
    Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index'])
        ->middleware('admin')
        ->name('admin.dashboard');
    
    Route::post('/admin/trade-points', [App\Http\Controllers\AdminController::class, 'updateTradePoints'])
        ->middleware('admin')
        ->name('admin.trade-points.update');

    Route::post('/admin/reports/{report}/resolve', [App\Http\Controllers\AdminController::class, 'resolveReport'])
        ->middleware('admin')
        ->name('admin.reports.resolve');

    Route::post('/admin/user-reports/{report}/resolve', [App\Http\Controllers\AdminController::class, 'resolveUserReport'])
        ->middleware('admin')
        ->name('admin.user-reports.resolve');

    Route::get('/admin/users', [App\Http\Controllers\AdminController::class, 'usersIndex'])
        ->middleware('admin')
        ->name('admin.users.index');
    Route::post('/admin/users/{user}/ban', [App\Http\Controllers\AdminController::class, 'banUser'])
        ->middleware('admin')
        ->name('admin.users.ban');
    Route::post('/admin/users/{user}/unban', [App\Http\Controllers\AdminController::class, 'unbanUser'])
        ->middleware('admin')
        ->name('admin.users.unban');
    Route::post('/admin/users/{user}/deduct-points', [App\Http\Controllers\AdminController::class, 'deductPoints'])
        ->middleware('admin')
        ->name('admin.users.deduct-points');

    Route::get('/admin/conversations', [App\Http\Controllers\AdminController::class, 'conversationsIndex'])
        ->middleware('admin')
        ->name('admin.conversations.index');
    Route::get('/admin/conversations/{conversation}', [App\Http\Controllers\AdminController::class, 'conversationShow'])
        ->middleware('admin')
        ->name('admin.conversations.show');

    Route::get('/admin/map', [App\Http\Controllers\AdminController::class, 'ticketsMap'])
        ->middleware('admin')
        ->name('admin.tickets.map');
    Route::get('/admin/tickets', [App\Http\Controllers\AdminController::class, 'ticketsByCity'])
        ->middleware('admin')
        ->name('admin.tickets.index');

    Route::get('/admin/categories', [App\Http\Controllers\AdminController::class, 'categoriesIndex'])
        ->middleware('admin')
        ->name('admin.categories.index');
    Route::post('/admin/categories', [App\Http\Controllers\AdminController::class, 'storeCategory'])
        ->middleware('admin')
        ->name('admin.categories.store');
    Route::delete('/admin/categories/{category}', [App\Http\Controllers\AdminController::class, 'destroyCategory'])
        ->middleware('admin')
        ->name('admin.categories.destroy');
});

require __DIR__.'/auth.php';
