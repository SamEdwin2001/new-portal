<?php

// database/migrations/2025_10_23_000002_add_last_read_to_conversation_participants.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('conversation_participants', function (Blueprint $t) {
            $t->timestamp('last_read_at')->nullable()->after('participant_id');
        });
    }
    public function down(): void {
        Schema::table('conversation_participants', function (Blueprint $t) {
            $t->dropColumn('last_read_at');
        });
    }
};
