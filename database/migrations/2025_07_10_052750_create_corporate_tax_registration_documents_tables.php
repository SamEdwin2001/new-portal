<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorporateTaxRegistrationDocumentsTables extends Migration
{

    public function up(): void
    {
        // Create the corporate_tax_registration_documents table
        Schema::create('corporate_tax_registration_documents', function (Blueprint $table) {
            $table->id();
            // Manually specify a shorter constraint name
            $table->foreignId('corporate_tax_registration_id')
                ->constrained('corporate_tax_registrations')
                ->onDelete('cascade')
                ->name('custom_corporate_tax_registration_id_foreign');  // Shortened name for the foreign key constraint
            $table->string('doc_type');
            $table->string('file_path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('corporate_tax_registration_documents');
    }
}
