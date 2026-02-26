<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'companies';

    protected $fillable = [
        'company_name', 'address', 'logo', 'status',
    ];
    public function departments() { return $this->hasMany(Department::class); }
public function designations() { return $this->hasMany(Designation::class); }
public function staffdetails() { return $this->hasMany(Staff::class); }
}
