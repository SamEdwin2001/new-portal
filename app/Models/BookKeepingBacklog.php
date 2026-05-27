<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookKeepingBacklog extends Model
{
    protected $table = 'book_keeping_backlog';

    protected $fillable = [
        'client_id',
        'trade_license',
        'moa',
        'emirates_id',
        'visa_copy',
        'sales_invoices',
        'bank_ac_number',
        'certificate_upload',
        'sales_purchases',
        'privious_vat_submission',
        'status',
    ];

    
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }
}
