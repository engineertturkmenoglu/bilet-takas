<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    private const COMMISSION_RATE = 0.03;

    public function run(): void
    {
        $soldTickets = Ticket::where('status', Ticket::STATUS_SOLD)
            ->whereNotNull('sold_to_user_id')
            ->with('user')
            ->get();

        foreach ($soldTickets as $ticket) {
            $total = (float) $ticket->price;
            $commission = round($total * self::COMMISSION_RATE, 2);

            $order = Order::firstOrCreate(
                [
                    'ticket_id' => $ticket->id,
                    'buyer_id' => $ticket->sold_to_user_id,
                ],
                [
                    'total_amount' => $total,
                    'commission_amount' => $commission,
                    'status' => 'paid',
                    'payment_key' => 'test_' . $ticket->id . '_' . uniqid(),
                ]
            );

            Payment::firstOrCreate(
                ['order_id' => $order->id],
                [
                    'payment_provider' => 'iyzipay',
                    'transaction_id' => 'txn_' . $order->id . '_' . uniqid(),
                    'amount' => $total,
                    'status' => 'success',
                    'payload' => [],
                ]
            );
        }
    }
}
