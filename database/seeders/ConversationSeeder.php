<?php

namespace Database\Seeders;

use App\Models\Conversation;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class ConversationSeeder extends Seeder
{
    public function run(): void
    {
        $buyer1 = User::where('email', 'user@bilettakas.com')->first();   // Standart kullanıcı
        $buyer2 = User::where('email', 'can@test.com')->first();
        $buyer3 = User::where('email', 'elif@test.com')->first();

        $tickets = Ticket::where('status', Ticket::STATUS_AVAILABLE)->take(15)->get();
        $buyers = collect([$buyer1, $buyer2, $buyer3])->filter();

        if ($buyers->isEmpty() || $tickets->isEmpty()) {
            return;
        }

        foreach ($tickets as $ticket) {
            $buyersForTicket = $buyers->filter(fn ($b) => $b->id !== $ticket->user_id)->take(2);
            foreach ($buyersForTicket as $buyer) {
                Conversation::firstOrCreate(
                    [
                        'ticket_id' => $ticket->id,
                        'buyer_id' => $buyer->id,
                    ]
                );
            }
        }
    }
}
