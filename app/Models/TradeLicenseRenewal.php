<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeLicenseRenewal extends Model
{
    protected $fillable = [
        'client_id',
        'trade_license_copy',
        'ejari_copy',
        'mobile_number',
        'email',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(TradeLicenseRenewalDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>