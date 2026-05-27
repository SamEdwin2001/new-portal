<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('custom_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('trade_license')->nullable();
            $table->text('moa')->nullable();
            $table->text('passport')->nullable();
            $table->text('eid')->nullable();
            $table->text('visa')->nullable();
            $table->text('mobile_no')->nullable();
            $table->text('email')->nullable();
            $table->text('office_address')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_registrations');
    }
};
