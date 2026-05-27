<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookKeepingService extends Model
{
    protected $table = 'book_keeping_services';

    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'aoa',
        'eid',
        'upfront_payment',
        'login_credentials',
        'bank_ac_number',
        'sales_purchases',
        'salary_labour',
        'rent_ejari',
        'login_creadentials',
        'status',
    ];

    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
