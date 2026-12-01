<?php

use App\Models\Ticket;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tickets:expire-past', function () {
    $count = \App\Models\Ticket::query()
        ->where('status', \App\Models\Ticket::STATUS_AVAILABLE)
        ->whereNull('sold_to_user_id')
        ->whereDate('event_date', '<', now()->toDateString())
        ->update(['status' => \App\Models\Ticket::STATUS_EXPIRED]);
    $this->info("Etkinlik tarihi geçmiş {$count} bilet pasife çekildi.");
})->purpose('Etkinlik tarihi geçmiş satılmamış biletleri expired yap');

// Etkinlik tarihi geçmiş satılmamış biletleri pasife (expired) çek (günlük)
Schedule::call(function () {
    Ticket::query()
        ->where('status', Ticket::STATUS_AVAILABLE)
        ->whereNull('sold_to_user_id')
        ->whereDate('event_date', '<', now()->toDateString())
        ->update(['status' => Ticket::STATUS_EXPIRED]);
})->daily();
