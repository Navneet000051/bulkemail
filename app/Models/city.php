<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class city extends Model
{
    use HasFactory;
    protected $table = 'cities'; // Specify the table name if it's not the plural of the model name
    protected $fillable = [
        'name',
        'state_id',
        'status',
    ];
    public function state()
    {
        return $this->belongsTo(state::class, 'state_id');
    }
    public function country()
    {
        return $this->belongsTo(country::class, 'country_id');
    }
    
    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'status' => 'boolean',
    ];
}
