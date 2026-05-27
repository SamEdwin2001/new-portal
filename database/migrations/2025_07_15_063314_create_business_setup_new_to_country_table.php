<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessSetupNewToCountryTable extends Migration
{
    public function up()
    {
        Schema::create('business_setup_new_to_country', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('passport_copy')->nullable();
            $table->text('white_background_photo')->nullable();
            $table->text('visa_copy')->nullable();
            $table->text('mobile_number')->nullable();
            $table->text('email')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('business_setup_new_to_country');
    }
}
