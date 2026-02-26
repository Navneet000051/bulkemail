<?php

namespace Database\Seeders;

use App\Models\Designation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DesignationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       Designation::updateOrCreate(['designation_name' => 'Super Admin'], [
            'company_id' => 1,
            'department_id' => 1,
            'position_by' => 1,
            'status' => 1,
        ]);
    }
}
