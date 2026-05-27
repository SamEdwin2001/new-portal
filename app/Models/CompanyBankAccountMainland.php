<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyBankAccountMainland extends Model
{
    protected $table = 'company_bank_account_mainland';
    
    protected $fillable = [
        'client_id',
        'trade_license_copy',
        'moa',
        'passport',
        'visa',
        'eid',
        'ejari_copy',
        'personal_bank_statement',
        'email',
        'uae_registered_mobile_number',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(CompanyBankAccountMainlandDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>