<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    private array $buyerMessages = [
        'Bu bilet hâlâ satılık mı?',
        'Fiyatta pazarlık payı var mı?',
        'Nerede buluşabiliriz?',
        'Ödemeyi nasıl yapacağız?',
        'Bilet orijinal mi, yazıcıdan çıktı mı?',
        'Tamam, alıyorum. İletişim bilgini paylaşır mısın?',
        'Yarın saat 14’te uygun musun?',
        'Teşekkürler, bilet sorunsuz geldi.',
    ];

    private array $sellerMessages = [
        'Evet, hâlâ satılık.',
        'Fiyat sabit maalesef, çok uygun zaten.',
        'Kadıköy veya Beşiktaş’ta teslim edebilirim.',
        'Havale veya uygulama üzerinden ödeme alıyorum.',
        'Orijinal bilet, etkinlik organizatöründen.',
        'İstediğin yerde buluşup teslim edebilirim.',
        'Evet 14’te uygunum, nerede olalım?',
        'Rica ederim, iyi eğlenceler.',
    ];

    public function run(): void
    {
        $conversations = Conversation::with(['ticket.user', 'buyer'])
            ->whereDoesntHave('messages')
            ->get();

        foreach ($conversations as $conversation) {
            $seller = $conversation->ticket->user;
            $buyer = $conversation->buyer;
            $messageCount = rand(4, 10);
            $createdAt = now()->subDays(rand(1, 5));

            for ($i = 0; $i < $messageCount; $i++) {
                $isBuyer = ($i % 2) === 0;
                $user = $isBuyer ? $buyer : $seller;
                $texts = $isBuyer ? $this->buyerMessages : $this->sellerMessages;
                $body = $texts[array_rand($texts)];

                Message::create([
                    'conversation_id' => $conversation->id,
                    'user_id' => $user->id,
                    'body' => $body,
                    'read_at' => $i < $messageCount - 1 ? $createdAt->copy()->addMinutes(2) : null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $createdAt = $createdAt->addMinutes(rand(5, 60));
            }
        }
    }
}
