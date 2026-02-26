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
        Schema::create('fake_mails', function (Blueprint $table) {
            $table->id();
            $table->string('authname');
            $table->string('authemail');
            $table->string('authmobile');
            $table->string('financialyear');
            $table->string('reason'); // e.g., bounce, invalid, domain error
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fake_mails');
    }
};
