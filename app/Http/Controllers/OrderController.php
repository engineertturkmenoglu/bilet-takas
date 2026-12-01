<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Setting;
use App\Models\Ticket;
// use App\Services\PaymentService; // Ödeme entegrasyonu devre dışı (Letgo tarzı)
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    // protected $paymentService; // Ödeme entegrasyonu devre dışı

    // public function __construct(PaymentService $paymentService)
    // {
    //     $this->paymentService = $paymentService;
    // }

    /** Ödeme/checkout devre dışı – alıcı satıcıyla mesajlaşarak anlaşır */
    // public function checkout(Ticket $ticket)
    // {
    //     if ($ticket->status !== 'available') {
    //         return redirect()->route('tickets.show', $ticket)->with('error', 'Bu bilet artık mevcut değil.');
    //     }
    //     if (request()->user()->id === $ticket->user_id) {
    //         return redirect()->route('tickets.show', $ticket)->with('error', 'Kendi biletinizi satın alamazsınız.');
    //     }
    //     return view('orders.checkout', compact('ticket'));
    // }

    /** Ödeme işlemi devre dışı – Letgo tarzı: ödeme platform dışı, satıcı "satıldı" işaretler */
    // public function store(Request $request, Ticket $ticket)
    // {
    //     if ($ticket->status !== 'available') {
    //         return back()->with('error', 'Bu bilet artık mevcut değil.');
    //     }
    //     if ($request->user()->id === $ticket->user_id) {
    //         return back()->with('error', 'Kendi biletinizi satın alamazsınız.');
    //     }
    //     $request->validate([
    //         'card_holder' => ['required', 'string', 'min:3'],
    //         'card_number' => ['required', 'string', 'min:16', 'regex:/^[0-9 ]+$/'],
    //         'expiry_date' => ['required', 'string', 'regex:/^(0[1-9]|1[0-2])\/?([0-9]{2})$/'],
    //         'cvv' => ['required', 'string', 'digits:3'],
    //     ]);
    //     $totalAmount = $ticket->price;
    //     $commissionRate = 0.03;
    //     $commissionAmount = $totalAmount * $commissionRate;
    //     try {
    //         DB::beginTransaction();
    //         $order = Order::create([
    //             'buyer_id' => $request->user()->id,
    //             'ticket_id' => $ticket->id,
    //             'total_amount' => $totalAmount,
    //             'commission_amount' => $commissionAmount,
    //             'status' => 'pending',
    //         ]);
    //         $paymentResult = $this->paymentService->process($order, $request->all());
    //         if ($paymentResult['success']) {
    //             $order->update(['status' => 'paid', 'payment_key' => $paymentResult['transaction_id']]);
    //             $ticket->update(['status' => 'sold']);
    //             $order->payment()->create([
    //                 'payment_provider' => 'mock',
    //                 'transaction_id' => $paymentResult['transaction_id'],
    //                 'amount' => $totalAmount,
    //                 'status' => 'success',
    //                 'payload' => $paymentResult,
    //             ]);
    //             DB::commit();
    //             return redirect()->route('tickets.index')->with('success', 'Bilet başarıyla satın alındı!');
    //         } else {
    //             throw new \Exception('Ödeme başarısız.');
    //         }
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return back()->with('error', 'Satın alma başarısız: ' . $e->getMessage());
    //     }
    // }

    /**
     * Alıcı: "Evet, bu bileti aldım" onayı – Satın aldığım biletler listesine eklenir.
     */
    public function confirmPurchase(Order $order)
    {
        if ($order->buyer_id !== request()->user()->id) {
            abort(403);
        }
        if ($order->status !== 'pending_buyer_confirm') {
            return back()->with('error', 'Bu sipariş onaylanamaz.');
        }
        $order->update(['status' => 'buyer_confirmed']);

        $pointsPerSale = Setting::getInt('trade_points_per_sale', 1);
        $pointsPerPurchase = Setting::getInt('trade_points_per_purchase', 1);
        $order->ticket->user->increment('trade_score', $pointsPerSale);
        $order->buyer->increment('trade_score', $pointsPerPurchase);

        return back()->with('success', 'Bilet "Satın aldığım biletler" listenize eklendi.');
    }

    /**
     * Alıcı: "Hayır, almadım" – Onay iptal, bilet tekrar satışa döner.
     */
    public function denyPurchase(Order $order)
    {
        if ($order->buyer_id !== request()->user()->id) {
            abort(403);
        }
        if ($order->status !== 'pending_buyer_confirm') {
            return back()->with('error', 'Bu sipariş reddedilemez.');
        }
        $order->update(['status' => 'cancelled']);
        $order->ticket->update([
            'status' => 'available',
            'sold_to_user_id' => null,
        ]);
        return back()->with('success', 'Onay isteği reddedildi. Bilet tekrar satışa açıldı.');
    }
}
