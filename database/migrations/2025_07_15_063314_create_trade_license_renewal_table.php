<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTradeLicenseRenewalTable extends Migration
{
    public function up()
    {
        Schema::create('trade_license_renewals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('trade_license_copy')->nullable();
            $table->text('ejari_copy')->nullable();
            $table->text('mobile_number')->nullable();
            $table->text('email')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('trade_license_renewals');
    }
}
