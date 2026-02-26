<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProdigyProNewsletter extends Model
{
    protected $table = 'prodigy_pro_newsletters';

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
