<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class state extends Model
{
    use HasFactory;
    protected $table = 'states'; // Specify the table name if it's not the plural of the model name
    protected $fillable = [
        'name',
        'country_id',
        'status',
    ];
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
}
