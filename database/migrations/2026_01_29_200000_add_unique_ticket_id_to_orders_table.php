<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bir bilet için en fazla bir sipariş olmalı (markAsSold updateOrCreate ile ticket_id kullanıyor).
     * Varsa duplicate order'ları (aynı ticket_id ile birden fazla) siler, sonra unique ekler.
     */
    public function up(): void
    {
        // Aynı ticket_id ile birden fazla sipariş varsa, en son kayıt (max id) dışındakileri sil
        $duplicates = DB::table('orders')
            ->select('ticket_id', DB::raw('MAX(id) as keep_id'))
            ->groupBy('ticket_id')
            ->havingRaw('COUNT(*) > 1')
            ->get();

        foreach ($duplicates as $row) {
            DB::table('orders')
                ->where('ticket_id', $row->ticket_id)
                ->where('id', '!=', $row->keep_id)
                ->delete();
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->unique('ticket_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['ticket_id']);
        });
    }
};
