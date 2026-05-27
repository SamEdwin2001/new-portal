<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audit', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('client_id');
            $table->text('trade_license')->nullable();
            $table->text('moa')->nullable();
            $table->text('legal_expense_invoice')->nullable();
            $table->text('passport')->nullable();
            $table->text('visa')->nullable();
            $table->text('emirates_id')->nullable();
            $table->text('inventory_details')->nullable();
            $table->text('share_respective_agreements')->nullable();
            $table->text('share_loan_repayment_schedule')->nullable();
            $table->text('trade_receivable')->nullable();
            $table->text('trade_payable')->nullable();
            $table->text('share_desposit_statement')->nullable();
            $table->text('bank_statement')->nullable();
            $table->text('related_party_documents')->nullable();
            $table->text('fta_login_credentials')->nullable();
            $table->text('fixed_assets')->nullable();
            $table->text('share_audit_report')->nullable();
            $table->text('share_draft_balance_sheet')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit');
    }
};
