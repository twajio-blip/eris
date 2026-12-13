<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbljob', function (Blueprint $table) {
            if (!Schema::hasColumn('tbljob', 'STARTTIME')) {
                $table->dateTime('STARTTIME')->nullable()->after('DATEPOSTED');
            }
            if (!Schema::hasColumn('tbljob', 'DEADLINE')) {
                $table->dateTime('DEADLINE')->nullable()->after('STARTTIME');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbljob', function (Blueprint $table) {
            $columns = array_filter(['STARTTIME', 'DEADLINE'], fn ($col) => Schema::hasColumn('tbljob', $col));
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};