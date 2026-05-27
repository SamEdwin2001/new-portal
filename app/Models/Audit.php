<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    protected $table = 'audit';

    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'legal_expense_invoice',
        'passport',
        'visa',
        'emirates_id',
        'inventory_details',
        'share_respective_agreements',
        'share_loan_repayment_schedule',
        'trade_receivable',
        'trade_payable',
        'share_desposit_statement',
        'bank_statement',
        'related_party_documents',
        'fta_login_credentials',
        'fixed_assets',
        'share_audit_report',
        'share_draft_balance_sheet',
        'status',
        'certificate_upload',
    ];

    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
