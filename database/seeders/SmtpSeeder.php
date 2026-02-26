<?php

namespace Database\Seeders;

use App\Models\Smtpsetting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SmtpSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

         Smtpsetting::updateOrCreate([
            'mail_mailer' => 'smtp',
            'mail_host' => 'smtp.rediffmailpro.com',
            'mail_port' => 465,
            'mail_username' => 'customersupport@bfccapital.com',
           'mail_password' => 'Harry@2022',
            'mail_encryption' => 'ssl',
            'mail_from_address' => 'customersupport@bfccapital.com',
            'mail_from_name' => 'BFC Capital',
            'mail_cc' => '[{"value":"navneetsingh.bfcsofttech@gmail.com"},{"value":"namratabfcsofttech@gmail.com"}]',
            'mail_bcc' => '[{"value":"navneetsingh.bfcsofttech@gmail.com"},{"value":"namratabfcsofttech@gmail.com"}]',
            'status' => 1,
            
        ]);
    }
}
