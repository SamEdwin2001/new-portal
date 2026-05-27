<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVisaApplicationTable extends Migration
{
    public function up()
    {
        Schema::create('visa_applications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('trade_license_copy')->nullable();
            $table->text('visa_type')->nullable(); // investor, employee
            $table->text('passport_copy')->nullable();
            $table->text('white_background_photo')->nullable();
            $table->text('offer_letter')->nullable();
            $table->text('visa_cancellation_copy')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('visa_applications');
    }
}
