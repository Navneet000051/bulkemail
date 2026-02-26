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
        $tables = [
            'capital_clients',
            'publication_clients',
            'prodigypro_clients',
            'prodigy_pro_newsletters',
            'klf_clients',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'financialmonth')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->string('financialmonth', 20)->nullable()->after('financialyear');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = [
            'capital_clients',
            'publication_clients',
            'prodigypro_clients',
            'prodigy_pro_newsletters',
            'klf_clients',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'financialmonth')) {
                Schema::table($table, function (Blueprint $table) {
                    $table->dropColumn('financialmonth');
                });
            }
        }
    }
};
