<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\User;
use App\Models\UserReport;
use Illuminate\Database\Seeder;

class UserReportSeeder extends Seeder
{
    private array $reasons = [
        'Sohbet sırasında hakaret etti.',
        'Bilet teslim etmedi, ödeme sonrası kayboldu.',
        'Sahte bilet satmaya çalıştı.',
        'Sürekli fiyat değiştiriyor, güvenilir değil.',
        'Küfürlü ve tehdit içeren mesajlar yazdı.',
        'Randevuya gelmedi, zaman kaybı.',
        'Bilet orijinal değilmiş, dolandırıcı.',
    ];

    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $conversations = Conversation::with(['ticket.user', 'buyer'])->get();
        $pairs = [];

        foreach ($conversations as $conversation) {
            $seller = $conversation->ticket->user;
            $buyer = $conversation->buyer;
            if (!$seller || !$buyer || $seller->id === $buyer->id) {
                continue;
            }
            // Alıcı satıcıyı şikayet etti
            $key1 = $seller->id . '_' . $buyer->id;
            if (!isset($pairs[$key1])) {
                $pairs[$key1] = ['reported' => $seller, 'by' => $buyer, 'conversation' => $conversation];
            }
            // Satıcı alıcıyı şikayet etti
            $key2 = $buyer->id . '_' . $seller->id;
            if (!isset($pairs[$key2])) {
                $pairs[$key2] = ['reported' => $buyer, 'by' => $seller, 'conversation' => $conversation];
            }
        }

        $statuses = [
            UserReport::STATUS_PENDING,
            UserReport::STATUS_PENDING,
            UserReport::STATUS_RESOLVED_VALID,
            UserReport::STATUS_RESOLVED_INVALID,
        ];
        $i = 0;
        foreach (array_slice($pairs, 0, 12, true) as $pair) {
            $reported = $pair['reported'];
            $by = $pair['by'];
            $conv = $pair['conversation'];
            $status = $statuses[$i % count($statuses)];
            $i++;

            UserReport::firstOrCreate(
                [
                    'reported_user_id' => $reported->id,
                    'reported_by' => $by->id,
                ],
                [
                    'conversation_id' => $conv->id,
                    'reason' => $this->reasons[array_rand($this->reasons)],
                    'status' => $status,
                    'resolved_at' => $status !== UserReport::STATUS_PENDING ? now()->subDays(rand(1, 10)) : null,
                    'resolved_by' => $status !== UserReport::STATUS_PENDING ? $admin?->id : null,
                    'admin_note' => $status !== UserReport::STATUS_PENDING ? 'İncelendi, gerekli işlem yapıldı.' : null,
                ]
            );
        }
    }
}
