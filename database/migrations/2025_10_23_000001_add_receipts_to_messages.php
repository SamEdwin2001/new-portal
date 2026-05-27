<?php

// database/migrations/2025_10_23_000001_add_receipts_to_messages.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('messages', function (Blueprint $t) {
            $t->timestamp('delivered_at')->nullable()->after('body');
            $t->timestamp('read_at')->nullable()->after('delivered_at');
        });
    }
    public function down(): void {
        Schema::table('messages', function (Blueprint $t) {
            $t->dropColumn(['delivered_at','read_at']);
        });
    }
};
