<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vat_registration_documents', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vat_registration_id');
            $table->string('doc_type');      // eg: trade_license, moa …
            $table->string('file_path');     // storage/app/…
            $table->timestamps();

            $table->foreign('vat_registration_id')
                  ->references('id')->on('vat_registrations')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vat_registration_documents');
    }
};
