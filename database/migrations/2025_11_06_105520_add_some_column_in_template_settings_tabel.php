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
        Schema::table('templatesettings', function (Blueprint $table) {
            $table->string('templatesubject')->nullable()->after('templatetype');
            $table->string('templatemedia')->nullable()->after('templatesubject');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('templatesettings', function (Blueprint $table) {
            $table->dropColumn('templatesubject');
            $table->dropColumn('templatemedia');
        });
    }
};
