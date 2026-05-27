<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCorporateTaxReturnFilingsTable extends Migration
{
    public function up()
    {
        Schema::create('corporate_tax_return_filings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('ct_trn_certificate')->nullable();
            $table->text('sales_invoices')->nullable();
            $table->text('purchase_invoices')->nullable();
            $table->text('bank_statement')->nullable();
            $table->text('fta_credentials')->nullable();
            $table->text('accounting_software')->nullable();
            $table->text('credit_debit_notes')->nullable();
            $table->text('audit_report_or_fs')->nullable();
            $table->text('trial_balance_pl')->nullable();
            $table->text('ejari_tenancy_contract')->nullable();
            $table->text('employee_contracts')->nullable();
            $table->text('legal_expenses')->nullable();
            $table->text('loan_repayment_schedule')->nullable();
            $table->text('related_party_transactions')->nullable();
            $table->text('lou')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('corporate_tax_return_filings');
    }
}

?>