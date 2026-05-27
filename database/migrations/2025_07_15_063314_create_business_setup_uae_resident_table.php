<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessSetupUaeResidentTable extends Migration
{
    public function up()
    {
        Schema::create('business_setup_uae_resident', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('passport_copy')->nullable();
            $table->text('white_background_photo')->nullable();
            $table->text('eid')->nullable();
            $table->text('visa')->nullable();
            $table->text('mobile_number')->nullable();
            $table->text('email')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('business_setup_uae_resident');
    }
}
