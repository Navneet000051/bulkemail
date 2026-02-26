<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SignatureSetting extends Model
{
    protected $table = "signaturesettings";
    protected $fillable = ['layout1', 'color1', 'layout2', 'color2', 'layout3', 'color3', 'layout4', 'color4', 'status', 'position_by'];    
}
