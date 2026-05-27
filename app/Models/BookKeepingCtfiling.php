<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookKeepingCtfiling extends Model
{
      protected $table = 'book_keeping_ctfiling';

    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'aoa',
        'eid',
        'bank_ac_number',
        'sales_purchases',
        'login_creadential',
        'audited_bs',
        'status',
    ];

    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
