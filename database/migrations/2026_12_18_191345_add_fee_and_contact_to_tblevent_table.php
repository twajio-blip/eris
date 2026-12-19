<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tblevent', function (Blueprint $table) {
            $table->boolean('IS_FREE')->default(true)->after('LOCATION');
            $table->unsignedInteger('FEE')->nullable()->after('IS_FREE');
            $table->string('CONTACT', 150)->nullable()->after('FEE');
        });
    }

    public function down(): void
    {
        Schema::table('tblevent', function (Blueprint $table) {
            $table->dropColumn(['IS_FREE', 'FEE', 'CONTACT']);
        });
    }
};
