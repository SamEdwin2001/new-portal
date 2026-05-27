<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyBankAccountFreezone extends Model
{
    protected $table = 'company_bank_account_freezone';
    
    protected $fillable = [
        'client_id',
        'trade_license_copy',
        'moa',
        'passport',
        'visa',
        'eid',
        'lease_agreement',
        'personal_bank_statement',
        'email',
        'uae_registered_mobile_number',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(CompanyBankAccountFreezoneDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>