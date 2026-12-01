<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ticket_reports', function (Blueprint $table) {
            $table->string('status', 32)->default('pending')->after('reason'); // pending, resolved_valid, resolved_invalid
            $table->timestamp('resolved_at')->nullable()->after('status');
            $table->foreignId('resolved_by')->nullable()->after('resolved_at')->constrained('users')->nullOnDelete();
            $table->string('admin_note', 500)->nullable()->after('resolved_by');
        });
    }

    public function down(): void
    {
        Schema::table('ticket_reports', function (Blueprint $table) {
            $table->dropForeign(['resolved_by']);
            $table->dropColumn(['status', 'resolved_at', 'resolved_by', 'admin_note']);
        });
    }
};
