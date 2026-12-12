<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('tblapplicants', 'APPLICANTSTATUS')) {
            Schema::table('tblapplicants', function (Blueprint $table) {
                $table->string('APPLICANTSTATUS', 20)->default('active')->after('NATIONALID');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tblapplicants', 'APPLICANTSTATUS')) {
            Schema::table('tblapplicants', function (Blueprint $table) {
                $table->dropColumn('APPLICANTSTATUS');
            });
        }
    }
};