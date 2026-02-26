<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Smtpsetting extends Model
{
     protected $table = "smtpsettings";
    protected $fillable = [
        "mail_mailer",
        "mail_host",
        "mail_port",
        "mail_username",
        "mail_password",
        "mail_encryption",
        "mail_from_address",
        "mail_from_name",
        "mail_cc",
        "mail_bcc",
    ] ;
}
