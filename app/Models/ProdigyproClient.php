<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdigyproClient extends Model
{
    protected $table = "prodigypro_clients";
     protected $fillable = [
        'name',
        'email',
        'mobile',
        'template_id',
        'financialyear',
        'status',   
    ];

    public function template()
    {
        return $this->belongsTo(TemplateSetting::class, 'template_id', 'id');
    }
}
