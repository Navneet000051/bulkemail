<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicationClient extends Model
{
    protected $table = 'publication_clients';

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
