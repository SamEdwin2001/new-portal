<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CorporateTaxRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'trade_license_files',
        'moa_files',
        'passport_files',
        'eid_files',
        'visa_files',
        'office_address_files',
        'bank_details_files',
        'fta_login_files',
        'mobile_files',
        'email_files',
        'bank_details',
        'fta_login',
        'mobile_no',
        'email',
        'office_address',
        'status',
        'certificate_upload',
    ];

    public function documents()
    {
        return $this->hasMany(CorporateTaxRegistrationDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>