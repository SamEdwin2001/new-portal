<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorporateTaxRegistrationTables extends Migration
{
    public function up()
    {
        // Create the corporate_tax_registrations table
        Schema::create('corporate_tax_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->onDelete('cascade'); // Foreign key to users table (clients)
            $table->string('bank_ac_no')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('mobile_no')->nullable();
            $table->string('email')->nullable();
            $table->string('iban')->nullable();
            $table->text('office_address')->nullable();
            $table->text('bank_address')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        // Drop the tables if migration is rolled back
        Schema::dropIfExists('corporate_tax_registrations');
    }
}
