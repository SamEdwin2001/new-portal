<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookKeepingVatfiling extends Model
{
    protected $table = 'book_keeping_vatfiling';

    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'aoa',
        'eid',
        'bank_ac_number',
        'sales_purchases',
        'login_creadentials',
        'status',
    ];

    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
