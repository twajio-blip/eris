<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add email & password columns to tblcompany if missing so companies can log in
        Schema::table('tblcompany', function (Blueprint $table) {
            if (!Schema::hasColumn('tblcompany', 'COMPANYEMAIL')) {
                $table->string('COMPANYEMAIL', 150)->nullable()->unique()->after('COMPANYCONTACTNO');
            }
            if (!Schema::hasColumn('tblcompany', 'COMPANYPASSWORD')) {
                $table->string('COMPANYPASSWORD', 255)->nullable()->after('COMPANYEMAIL');
            }
            if (!Schema::hasColumn('tblcompany', 'COMPANYSTATUS')) {
                $table->string('COMPANYSTATUS', 30)->default('pending')->after('COMPANYMISSION');
            }
            if (!Schema::hasColumn('tblcompany', 'CREATED_AT')) {
                $table->timestamps();
            }
        });

        // 2. Create settings table for Admin "Auto-Accept Company" toggle
        if (!Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }

        DB::table('settings')->updateOrInsert(
            ['key' => 'auto_accept_companies'],
            ['value' => '0', 'created_at' => now(), 'updated_at' => now()]
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');

        Schema::table('tblcompany', function (Blueprint $table) {
            $cols = array_filter(
                ['COMPANYEMAIL', 'COMPANYPASSWORD'],
                fn ($col) => Schema::hasColumn('tblcompany', $col)
            );
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};