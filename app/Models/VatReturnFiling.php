<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class VatReturnFiling extends Model
{
    protected $fillable = [
        'client_id',
        'vat_trn_certificate',
        'sales_invoices',
        'purchase_invoices',
        'bank_statement',
        'import_invoices',
        'fta_credentials',
        'accounting_software',
        'credit_debit_notes',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(VatReturnFilingDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
    
}

?>