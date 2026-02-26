<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = [
            'capital_clients',
            'publication_clients',
            'prodigypro_clients',
            'prodigy_pro_newsletters',
            'klf_clients',
        ];

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $t) use ($tableName) {
                if (Schema::hasColumn($tableName, 'authname')) {
                    $t->renameColumn('authname', 'name');
                }
                if (Schema::hasColumn($tableName, 'authemail')) {
                    $t->renameColumn('authemail', 'email');
                }
                if (Schema::hasColumn($tableName, 'authmobile')) {
                    $t->renameColumn('authmobile', 'mobile');
                }
            });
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

        foreach ($tables as $tableName) {
            Schema::table($tableName, function (Blueprint $t) use ($tableName) {
                if (Schema::hasColumn($tableName, 'name')) {
                    $t->renameColumn('name', 'authname');
                }
                if (Schema::hasColumn($tableName, 'email')) {
                    $t->renameColumn('email', 'authemail');
                }
                if (Schema::hasColumn($tableName, 'mobile')) {
                    $t->renameColumn('mobile', 'authmobile');
                }
            });
        }
    }
};
