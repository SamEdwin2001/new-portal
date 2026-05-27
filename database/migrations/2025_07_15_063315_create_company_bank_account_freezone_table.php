<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyBankAccountFreezoneTable extends Migration
{
    public function up()
    {
        Schema::create('company_bank_account_freezone', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('trade_license_copy')->nullable();
            $table->text('moa')->nullable();
            $table->text('passport')->nullable();
            $table->text('visa')->nullable();
            $table->text('eid')->nullable();
            $table->text('lease_agreement')->nullable();
            $table->text('personal_bank_statement')->nullable();
            $table->text('email')->nullable();
            $table->text('uae_registered_mobile_number')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('company_bank_account_freezone');
    }
}
