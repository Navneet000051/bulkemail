<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';
    protected $fillable = [
        'department_name',
        'company_id',
        'position_by',
        'status'
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
    public function designations() { return $this->hasMany(Designation::class); }
public function staffdetails() { return $this->hasMany(Staff::class); }
}
