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
        Schema::create('signaturesettings', function (Blueprint $table) {
            $table->id();
            $table->string('layout1')->nullable();
            $table->string('color1')->nullable();
            $table->string('layout2')->nullable();
            $table->string('color2')->nullable();
            $table->string('layout3')->nullable();
            $table->string('color3')->nullable();
            $table->string('layout4')->nullable();
            $table->string('color4')->nullable();
            $table->string('status')->nullable();
            $table->integer('position_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('signaturesettings');
    }
};
