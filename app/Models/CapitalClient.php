<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CapitalClient extends Model
{
    
    protected $table = 'capital_clients';

    protected $fillable = [
        'name',
        'email',
        'mobile',
        'rmname',
        'template_id',
        'financialyear',
        'status',
    ];

    public function template()
    {
        return $this->belongsTo(TemplateSetting::class, 'template_id', 'id');
    }
}
