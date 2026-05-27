<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CorporateTaxReturnFiling extends Model
{
    protected $fillable = [
        'client_id',
        'ct_trn_certificate',
        'sales_invoices',
        'purchase_invoices',
        'bank_statement',
        'fta_credentials',
        'accounting_software',
        'credit_debit_notes',
        'audit_report_or_fs',
        'trial_balance_pl',
        'ejari_tenancy_contract',
        'employee_contracts',
        'legal_expenses',
        'loan_repayment_schedule',
        'related_party_transactions',
        'lou',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(CorporateTaxReturnFilingDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
