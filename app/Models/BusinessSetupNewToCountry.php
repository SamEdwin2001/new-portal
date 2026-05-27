<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessSetupNewToCountry extends Model
{
    protected $table = 'business_setup_new_to_country';
    
    protected $fillable = [
        'client_id',
        'passport_copy',
        'white_background_photo',
        'visa_copy',
        'mobile_number',
        'email',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(BusinessSetupNewToCountryDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>