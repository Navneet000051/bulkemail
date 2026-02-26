<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('staffdetails', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->string('employee_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('mobile')->nullable();
            $table->string('alternate_mobile')->nullable();
            $table->string('gender')->nullable();
            $table->string('dob')->nullable();
            $table->integer('smtpsetting_id')->nullable();
            $table->integer('template_id')->nullable();
            $table->integer('signature_id')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('p_address')->nullable();
            $table->string('p_country')->nullable();
            $table->string('p_state')->nullable();
            $table->string('p_city')->nullable();
            $table->string('p_pincode')->nullable();
            $table->string('r_address')->nullable();
            $table->string('r_country')->nullable();
            $table->string('r_state')->nullable();
            $table->string('r_city')->nullable();
            $table->string('r_pincode')->nullable();
            $table->string('company_id')->nullable();
            $table->string('department_id')->nullable();
            $table->string('designation_id')->nullable();
            $table->string('role_id')->nullable();
            $table->string('joining_date')->nullable();
            $table->string('confirmation_date')->nullable();
            $table->string('exit_date')->nullable();
            $table->string('icon')->nullable();
            $table->boolean('status')->default(true);
            $table->string('aadhar_number')->nullable();
            $table->string('aadhar_certificate')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('pan_certificate')->nullable();
            $table->string('domicile')->nullable();
            $table->string('employee_category')->nullable();
            $table->string('experience_letter')->nullable();
            $table->string('offer_letter')->nullable();
            $table->string('revealing_letter')->nullable();
            $table->string('joining_letter')->nullable();
            $table->string('bankname')->nullable();
            $table->string('accountnumber')->nullable();
            $table->string('ifsccode')->nullable();
            $table->string('bankaddress')->nullable();
            $table->string('bankdoc1')->nullable();
            $table->string('bankdoc2')->nullable();
             $table->string('team_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staffdetails');
    }
};
