<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $konser = Category::where('slug', 'konser')->first();
        $tiyatro = Category::where('slug', 'tiyatro')->first();
        $spor = Category::where('slug', 'spor')->first();
        $festival = Category::where('slug', 'festival')->first();
        $sinema = Category::where('slug', 'sinema')->first();

        $seller = User::where('email', 'seller@example.com')->first();
        $ayse = User::where('email', 'ayse@test.com')->first();
        $mehmet = User::where('email', 'mehmet@test.com')->first();
        $zeynep = User::where('email', 'zeynep@test.com')->first();
        $can = User::where('email', 'can@test.com')->first();
        $elif = User::where('email', 'elif@test.com')->first();
        $buyerUser = User::where('email', 'user@bilettakas.com')->first();

        $allTickets = [
            // İstanbul - available
            ['user' => $seller, 'title' => 'Concert: The Weeknd', 'description' => 'Ön sıra, mükemmel koltuk.', 'price' => 150, 'location' => 'İstanbul Stadium', 'city' => 'İstanbul', 'days' => 10, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $seller, 'title' => 'Tiyatro: Hamlet', 'description' => 'Balkon koltuk, 2 kişilik.', 'price' => 50, 'location' => 'Şehir Tiyatrosu', 'city' => 'İstanbul', 'days' => 5, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $tiyatro, 'sold_to' => null],
            ['user' => $ayse, 'title' => 'Fenerbahçe - Galatasaray Derbi', 'description' => 'Tribün bilet, 2 adet yan yana.', 'price' => 400, 'location' => 'Ülker Stadyumu', 'city' => 'İstanbul', 'days' => 14, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $spor, 'sold_to' => null],
            ['user' => $ayse, 'title' => 'Rock Festival: Park Stage', 'description' => 'VIP giriş, 1 kişi.', 'price' => 350, 'location' => 'Maçka Park', 'city' => 'İstanbul', 'days' => 30, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $festival, 'sold_to' => null],
            ['user' => $mehmet, 'title' => 'Duman Konseri', 'description' => 'Ortasıra koltuk.', 'price' => 220, 'location' => 'KüçükÇiftlik Park', 'city' => 'İstanbul', 'days' => 7, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $zeynep, 'title' => 'Tiyatro: Bir Yaz Gecesi Rüyası', 'description' => 'Sahne önü, tek koltuk.', 'price' => 75, 'location' => 'İstanbul Devlet Tiyatrosu', 'city' => 'İstanbul', 'days' => 3, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $tiyatro, 'sold_to' => null],
            // İstanbul - SOLD
            ['user' => $mehmet, 'title' => 'Sagopa Kajmer Konser', 'description' => 'Standing alan, 2 bilet.', 'price' => 180, 'location' => 'Volkswagen Arena', 'city' => 'İstanbul', 'days' => 21, 'status' => Ticket::STATUS_SOLD, 'category' => $konser, 'sold_to' => $buyerUser],
            ['user' => $seller, 'title' => 'Mor ve Ötesi Konseri', 'description' => '2. kademe koltuk.', 'price' => 190, 'location' => 'Zorlu PSM', 'city' => 'İstanbul', 'days' => -2, 'status' => Ticket::STATUS_SOLD, 'category' => $konser, 'sold_to' => $can],
            // Ankara
            ['user' => $ayse, 'title' => 'Ankara Arena Basketbol Maçı', 'description' => 'Tribün, 2 bilet.', 'price' => 120, 'location' => 'Ankara Arena', 'city' => 'Ankara', 'days' => 6, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $spor, 'sold_to' => null],
            ['user' => $mehmet, 'title' => 'Ankara Devlet Tiyatrosu: Kürk Mantolu Madonna', 'description' => 'Salon ortası.', 'price' => 60, 'location' => 'Küçük Tiyatro', 'city' => 'Ankara', 'days' => 12, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $tiyatro, 'sold_to' => null],
            ['user' => $zeynep, 'title' => 'Ankara Konser: Manga', 'description' => 'VIP alan.', 'price' => 280, 'location' => 'Jolly Joker Ankara', 'city' => 'Ankara', 'days' => 8, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $seller, 'title' => 'Ankara Gençlik Parkı Festival', 'description' => 'Günlük giriş bileti.', 'price' => 95, 'location' => 'Gençlik Parkı', 'city' => 'Ankara', 'days' => 25, 'status' => Ticket::STATUS_SOLD, 'category' => $festival, 'sold_to' => $elif],
            // İzmir
            ['user' => $can, 'title' => 'İzmir Kültürpark Konser', 'description' => 'Ön sıra 2 kişi.', 'price' => 165, 'location' => 'Kültürpark Açıkhava', 'city' => 'İzmir', 'days' => 15, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $elif, 'title' => 'İzmir Devlet Tiyatrosu', 'description' => 'Tek koltuk.', 'price' => 45, 'location' => 'Konak Sahne', 'city' => 'İzmir', 'days' => 4, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $tiyatro, 'sold_to' => null],
            ['user' => $ayse, 'title' => 'Göztepe - Karşıyaka Derbi', 'description' => 'Tribün bilet.', 'price' => 85, 'location' => 'Gürsel Aksel Stadyumu', 'city' => 'İzmir', 'days' => 20, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $spor, 'sold_to' => null],
            ['user' => $mehmet, 'title' => 'İzmir Efes Konseri', 'description' => 'Standing.', 'price' => 200, 'location' => 'Kültürpark', 'city' => 'İzmir', 'days' => 11, 'status' => Ticket::STATUS_SOLD, 'category' => $konser, 'sold_to' => $buyerUser],
            // Antalya
            ['user' => $zeynep, 'title' => 'Antalya Açıkhava Konseri', 'description' => '2 bilet yan yana.', 'price' => 240, 'location' => 'Lara Açıkhava', 'city' => 'Antalya', 'days' => 18, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $can, 'title' => 'Antalya Film Festivali', 'description' => 'Gala gecesi 1 kişi.', 'price' => 150, 'location' => 'Antalya Kültür Merkezi', 'city' => 'Antalya', 'days' => 22, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $sinema, 'sold_to' => null],
            ['user' => $seller, 'title' => 'Antalya Spor Salonu Voleybol', 'description' => 'Tribün 2 bilet.', 'price' => 70, 'location' => 'Dilek Sabancı Spor Salonu', 'city' => 'Antalya', 'days' => 9, 'status' => Ticket::STATUS_SOLD, 'category' => $spor, 'sold_to' => $ayse],
            // Bursa
            ['user' => $elif, 'title' => 'Bursa Merinos Konser', 'description' => 'Salon koltuk.', 'price' => 130, 'location' => 'Merinos KKK', 'city' => 'Bursa', 'days' => 13, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $mehmet, 'title' => 'Bursaspor Maç Bileti', 'description' => '1 adet tribün.', 'price' => 55, 'location' => 'Timsah Arena', 'city' => 'Bursa', 'days' => 16, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $spor, 'sold_to' => null],
            ['user' => $ayse, 'title' => 'Bursa Tiyatro: Keşanlı Ali', 'description' => '2 kişilik.', 'price' => 80, 'location' => 'Bursa Devlet Tiyatrosu', 'city' => 'Bursa', 'days' => 5, 'status' => Ticket::STATUS_SOLD, 'category' => $tiyatro, 'sold_to' => $can],
            // Adana
            ['user' => $can, 'title' => 'Adana 5 Ocak Stadyumu Maç', 'description' => 'Tribün 2 bilet.', 'price' => 90, 'location' => '5 Ocak Stadyumu', 'city' => 'Adana', 'days' => 19, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $spor, 'sold_to' => null],
            ['user' => $zeynep, 'title' => 'Adana Konser: Dolu Kadehi Ters Tut', 'description' => 'VIP.', 'price' => 175, 'location' => 'Adana Merkez Park', 'city' => 'Adana', 'days' => 28, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            // Konya
            ['user' => $seller, 'title' => 'Konya Mevlana Etkinliği', 'description' => '1 kişi giriş.', 'price' => 40, 'location' => 'Mevlana Kültür Merkezi', 'city' => 'Konya', 'days' => 17, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $festival, 'sold_to' => null],
            ['user' => $elif, 'title' => 'Konyaspor Maç Bileti', 'description' => 'Tribün.', 'price' => 65, 'location' => 'Konya Büyükşehir Stadyumu', 'city' => 'Konya', 'days' => 10, 'status' => Ticket::STATUS_SOLD, 'category' => $spor, 'sold_to' => $mehmet],
            // Gaziantep
            ['user' => $mehmet, 'title' => 'Gaziantep Arena Konser', 'description' => '2 bilet.', 'price' => 210, 'location' => 'Gaziantep Arena', 'city' => 'Gaziantep', 'days' => 24, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $konser, 'sold_to' => null],
            ['user' => $can, 'title' => 'Gaziantep Tiyatro Festivali', 'description' => 'Tek gün bilet.', 'price' => 55, 'location' => 'Gaziantep Devlet Tiyatrosu', 'city' => 'Gaziantep', 'days' => 6, 'status' => Ticket::STATUS_AVAILABLE, 'category' => $tiyatro, 'sold_to' => null],
        ];

        foreach ($allTickets as $t) {
            if (!$t['user']) {
                continue;
            }
            $data = [
                'user_id' => $t['user']->id,
                'title' => $t['title'],
                'description' => $t['description'],
                'price' => $t['price'],
                'location' => $t['location'],
                'city' => $t['city'],
                'event_date' => now()->addDays($t['days']),
                'status' => $t['status'],
                'category_id' => $t['category']?->id,
            ];
            if ($t['sold_to']) {
                $data['sold_to_user_id'] = $t['sold_to']->id;
            }
            Ticket::firstOrCreate(
                ['user_id' => $t['user']->id, 'title' => $t['title']],
                array_filter($data)
            );
        }
    }
}
