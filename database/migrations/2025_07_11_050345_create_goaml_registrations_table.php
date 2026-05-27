<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGoAmlRegistrationsTable extends Migration
{
    public function up()
    {
        Schema::create('goaml_registrations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('trade_license')->nullable();
            $table->text('moa')->nullable();
            $table->text('passport')->nullable();
            $table->text('eid')->nullable();
            $table->text('visa')->nullable();
            $table->text('mobile_no')->nullable();
            $table->text('email')->nullable();
            $table->text('representative_doc')->nullable(); // passport/eid of rep or 3rd party
            $table->text('bic')->nullable(); // from bank details
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('goaml_registrations');
    }
}
