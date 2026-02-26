<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TemplateSetting extends Model
{
    
    protected $table = 'templatesettings';
    protected $fillable = ['templatetype', 'templatesubject', 'templatemedia', 'templatedata', 'status', 'position_by'];
}
