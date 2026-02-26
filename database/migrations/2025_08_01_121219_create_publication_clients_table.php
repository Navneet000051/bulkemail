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
        Schema::create('publication_clients', function (Blueprint $table) {
            $table->id();
            $table->string('authname')->nullable();
            $table->string('authemail')->nullable();
            $table->string('authmobile')->nullable();
            $table->string('pcname')->nullable();
            $table->string('pmname')->nullable();
            $table->string('financialyear')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publication_clients');
    }
};
