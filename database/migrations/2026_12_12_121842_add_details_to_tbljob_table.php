<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tbljob', function (Blueprint $table) {
            $table->string('LOCATION', 255)->default('')->after('SALARIES');
            $table->boolean('IS_NEGOTIABLE')->default(false)->after('LOCATION');
            $table->string('EXPERIENCE', 255)->default('')->after('IS_NEGOTIABLE');
            $table->unsignedTinyInteger('AGE_MIN')->nullable()->after('EXPERIENCE');
            $table->unsignedTinyInteger('AGE_MAX')->nullable()->after('AGE_MIN');
        });
    }

    public function down(): void
    {
        Schema::table('tbljob', function (Blueprint $table) {
            $table->dropColumn([
                'LOCATION',
                'IS_NEGOTIABLE',
                'EXPERIENCE',
                'AGE_MIN',
                'AGE_MAX',
            ]);
        });
    }
};