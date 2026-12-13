<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tblcompany', function (Blueprint $table) {
            if (!Schema::hasColumn('tblcompany', 'LOCATIONID')) {
                $table->unsignedInteger('LOCATIONID')->nullable()->after('COMPANYADDRESS');
            }
            if (!Schema::hasColumn('tblcompany', 'COMPANYLOGO')) {
                $table->string('COMPANYLOGO', 255)->nullable()->after('COMPANYMISSION');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tblcompany', function (Blueprint $table) {
            $cols = array_filter(
                ['LOCATIONID', 'COMPANYLOGO'],
                fn ($col) => Schema::hasColumn('tblcompany', $col)
            );

            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
