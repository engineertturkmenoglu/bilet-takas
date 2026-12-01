<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Etkinlik tarihi geçmiş satılmamış biletleri "expired" yapabilmek için status enum'a ekleme.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('available', 'sold', 'expired') DEFAULT 'available'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE tickets MODIFY COLUMN status ENUM('available', 'sold') DEFAULT 'available'");
    }
};
