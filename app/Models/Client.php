<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Client extends Authenticatable
{
    use Notifiable, HasApiTokens;

    protected $guard = 'client';

    protected $fillable = ['name', 'email', 'phone', 'password', 'otp_code', 'otp_expires_at'];

    protected $hidden = ['password', 'remember_token'];
}
