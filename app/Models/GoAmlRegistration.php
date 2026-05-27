<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoAmlRegistration extends Model
{
    protected $table = 'goaml_registrations';
    
    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'passport',
        'eid',
        'visa',
        'mobile_no',
        'email',
        'representative_doc',
        'bic',
        'status',
        'certificate_upload',
    ];
    
    public function documents()
    {
        return $this->hasMany(GoAmlRegistrationDocument::class);
    }
    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}

?>