<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TradeScoreSeeder extends Seeder
{
    /**
     * Satış/alım sayısına göre ticaret puanı (0-100).
     */
    public function run(): void
    {
        $baseScore = 65;
        $perSale = 5;
        $maxScore = 98;

        // Satıcılar: satılan bilet sayısına göre
        $sellerCounts = Ticket::where('status', Ticket::STATUS_SOLD)
            ->whereNotNull('sold_to_user_id')
            ->select('user_id', DB::raw('count(*) as cnt'))
            ->groupBy('user_id')
            ->pluck('cnt', 'user_id');

        foreach ($sellerCounts as $userId => $count) {
            $score = min($maxScore, $baseScore + (int) $count * $perSale + rand(0, 8));
            User::where('id', $userId)->update(['trade_score' => $score]);
        }

        // Alıcılar: satın alma sayısına göre
        $buyerCounts = Order::where('status', 'paid')
            ->select('buyer_id', DB::raw('count(*) as cnt'))
            ->groupBy('buyer_id')
            ->pluck('cnt', 'buyer_id');

        foreach ($buyerCounts as $userId => $count) {
            $score = min($maxScore, $baseScore + (int) $count * $perSale + rand(0, 10));
            User::where('id', $userId)->update(['trade_score' => $score]);
        }

        // Hiç işlem yapmamış kullanıcılar: düşük veya orta puan
        User::where('trade_score', 0)->each(function (User $u) {
            $u->update(['trade_score' => rand(50, 72)]);
        });
    }
}
