<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class Employee extends Authenticatable
{
    use Notifiable, HasRoles, HasApiTokens;

    protected $guard = 'employee';

    protected $fillable = [
        'client_id','assign_staff', 'name', 'email', 'password','department_id','designation_id','accessible_departments',
    ];

    protected $hidden = ['password', 'remember_token'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    
    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }
    
    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assign_staff');
    }

}