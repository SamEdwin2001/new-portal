<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaApplication extends Model
{
    protected $fillable = [
        'client_id',
        'trade_license_copy',
        'visa_type',
        'passport_copy',
        'white_background_photo',
        'offer_letter',
        'visa_cancellation_copy',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(VisaApplicationDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>