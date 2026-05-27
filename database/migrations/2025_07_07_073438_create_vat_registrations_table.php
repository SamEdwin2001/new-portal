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
        Schema::create('vat_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');            
            /* plain-text fields (7-13) */
            $table->string('bank_ac_no')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('email')->nullable();
            $table->string('iban')->nullable();
            $table->text('office_address')->nullable();
            $table->text('bank_address')->nullable();

            $table->timestamps();

            $table->foreign('client_id')
                  ->references('id')->on('clients')
                  ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vat_registrations');
    }
};
