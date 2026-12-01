<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\User;
use App\Models\TicketReport;
use Illuminate\Database\Seeder;

class TicketReportSeeder extends Seeder
{
    private array $reasons = [
        'Bilet sahte görünüyor, QR kod çalışmıyor.',
        'Fiyat aşırı yüksek, fırsatçılık.',
        'Aynı bilet birden fazla kez satılıyor.',
        'Etkinlik iptal edilmiş, hâlâ satılık gösteriyor.',
        'Yanıltıcı açıklama, bilet farklı çıktı.',
    ];

    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $tickets = Ticket::where('status', Ticket::STATUS_AVAILABLE)->take(15)->get();
        $reporters = User::where('role', 'user')->whereNotIn('email', ['admin@bilettakas.com'])->get();

        if ($reporters->isEmpty() || $tickets->isEmpty()) {
            return;
        }

        $statuses = [
            TicketReport::STATUS_PENDING,
            TicketReport::STATUS_PENDING,
            TicketReport::STATUS_RESOLVED_VALID,
            TicketReport::STATUS_RESOLVED_INVALID,
        ];
        $created = 0;
        foreach ($tickets as $ticket) {
            $num = min(2, $reporters->count());
            $selected = $num === 1 ? collect([$reporters->first()]) : $reporters->random($num);
            foreach ($selected as $reporter) {
                if ($reporter->id === $ticket->user_id) {
                    continue;
                }
                $status = $statuses[$created % count($statuses)];
                TicketReport::firstOrCreate(
                    [
                        'ticket_id' => $ticket->id,
                        'user_id' => $reporter->id,
                    ],
                    [
                        'reason' => $this->reasons[array_rand($this->reasons)],
                        'status' => $status,
                        'resolved_at' => $status !== TicketReport::STATUS_PENDING ? now()->subDays(rand(1, 7)) : null,
                        'resolved_by' => $status !== TicketReport::STATUS_PENDING ? $admin?->id : null,
                        'admin_note' => $status !== TicketReport::STATUS_PENDING ? 'Şikayet incelendi.' : null,
                    ]
                );
                $created++;
                if ($created >= 14) {
                    break 2;
                }
            }
        }
    }
}
