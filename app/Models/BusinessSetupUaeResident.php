<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetupUaeResident extends Model
{
    protected $table = 'business_setup_uae_resident';
    
    protected $fillable = [
        'client_id',
        'passport_copy',
        'white_background_photo',
        'eid',
        'visa',
        'mobile_number',
        'email',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(BusinessSetupUaeResidentDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>