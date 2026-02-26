<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Company::updateOrCreate(['company_name' => 'BFC Softtech Pvt. Ltd.'], [
            'logo' => 'company/VgdNVgqqXoqIXOOJcGB6WIhYFxGrRbgosjTYTOLR.webp',
            'address' => 'Lucknow',
            'position_by' => 1,
            'status' => 1,
        ]);
    }
}
