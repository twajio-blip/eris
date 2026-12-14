<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbljob', function (Blueprint $table) {
            if (! Schema::hasColumn('tbljob', 'ALLOW_PORTAL_APPLY')) {
                $table->boolean('ALLOW_PORTAL_APPLY')->default(true)->after('JOBSTATUS');
            }
            if (! Schema::hasColumn('tbljob', 'APPLY_URL')) {
                $table->string('APPLY_URL', 500)->nullable()->after('ALLOW_PORTAL_APPLY');
            }
            if (! Schema::hasColumn('tbljob', 'APPLY_EMAIL')) {
                $table->string('APPLY_EMAIL', 150)->nullable()->after('APPLY_URL');
            }
        });

        Schema::table('tbljobregistration', function (Blueprint $table) {
            if (! Schema::hasColumn('tbljobregistration', 'COVER_LETTER')) {
                $table->longText('COVER_LETTER')->nullable()->after('REMARKS');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tbljob', function (Blueprint $table) {
            $cols = array_filter(
                ['ALLOW_PORTAL_APPLY', 'APPLY_URL', 'APPLY_EMAIL'],
                fn ($col) => Schema::hasColumn('tbljob', $col)
            );
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('tbljobregistration', function (Blueprint $table) {
            if (Schema::hasColumn('tbljobregistration', 'COVER_LETTER')) {
                $table->dropColumn('COVER_LETTER');
            }
        });
    }
};
