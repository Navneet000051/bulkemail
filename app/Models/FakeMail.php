<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FakeMail extends Model
{
    protected $table = 'fake_mails';
     protected $fillable = [
        'name',
        'email',
        'mobile',
        'financialyear',
        'reason', // e.g., bounce, invalid, domain error
    ];
}
