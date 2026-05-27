<?php

// database/migrations/2025_10_24_000001_create_attachments_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('attachments', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('conversation_id');
            $t->string('uploader_type');  // App\Models\Employee|Client
            $t->unsignedBigInteger('uploader_id');
            $t->string('type');           // image|file|audio
            $t->string('disk')->default('public');
            $t->string('path');           // storage path
            $t->string('name');           // original filename
            $t->string('mime')->nullable();
            $t->unsignedBigInteger('size')->default(0);
            $t->unsignedInteger('duration_ms')->nullable(); // for audio
            $t->timestamps();
        });

        // message links an attachment (nullable)
        Schema::table('messages', function (Blueprint $t) {
            $t->string('kind')->default('text');       // text|image|file|audio
            $t->unsignedBigInteger('attachment_id')->nullable()->after('body');
        });
    }

    public function down(): void {
        Schema::table('messages', function (Blueprint $t) {
            $t->dropColumn(['kind','attachment_id']);
        });
        Schema::dropIfExists('attachments');
    }
};
