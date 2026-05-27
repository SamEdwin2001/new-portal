<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVatReturnFilingsTable extends Migration
{
    public function up()
    {
        Schema::create('vat_return_filings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('vat_trn_certificate')->nullable();
            $table->text('sales_invoices')->nullable();
            $table->text('purchase_invoices')->nullable();
            $table->text('bank_statement')->nullable();
            $table->text('import_invoices')->nullable();
            $table->text('fta_credentials')->nullable();
            $table->text('accounting_software')->nullable();
            $table->text('credit_debit_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vat_return_filings');
    }
}
