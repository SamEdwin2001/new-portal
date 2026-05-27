<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuleDepartmentAccess extends Model
{
    protected $table = 'module_department_access';
    
    protected $fillable = ['module_name', 'department_id'];
}
