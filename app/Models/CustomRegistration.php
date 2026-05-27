<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomRegistration extends Model
{
    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'passport',
        'eid',
        'visa',
        'mobile_no',
        'email',
        'office_address',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(CustomRegistrationDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>