<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VatRegistration extends Model
{
    protected $fillable = [
        'client_id',
        'bank_ac_no','bank_name','mobile_no',
        'email','iban','office_address','bank_address',
        'status','certificate_upload',
    ];

    public function documents()
    {
        return $this->hasMany(VatRegistrationDocument::class, 'vat_registration_id');
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>