<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KlfClient extends Model
{
    protected $table = 'klf_clients';
      protected $fillable = [
        'name',
        'email',
        'mobile',
        'template_id',
        'pcname',
        'pmname',
        'financialyear',
        'status',   
    ];
    public function template()
    {
        return $this->belongsTo(TemplateSetting::class, 'template_id', 'id');
    }
}
