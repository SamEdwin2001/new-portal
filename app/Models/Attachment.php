<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Attachment extends Model
{
    protected $fillable = [
        'conversation_id','uploader_type','uploader_id','type','disk','path','name','mime','size','duration_ms'
    ];

    protected $appends = ['url'];

    public function getUrlAttribute() {
        return Storage::disk($this->disk)->url($this->path);
    }
}
