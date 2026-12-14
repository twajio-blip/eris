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
        Schema::table('tblapplicants', function (Blueprint $table) {
            if (! Schema::hasColumn('tblapplicants', 'FATHER_NAME')) {
                $table->string('FATHER_NAME', 120)->nullable()->after('LNAME');
            }
            if (! Schema::hasColumn('tblapplicants', 'MOTHER_NAME')) {
                $table->string('MOTHER_NAME', 120)->nullable()->after('FATHER_NAME');
            }
            if (! Schema::hasColumn('tblapplicants', 'RELIGION')) {
                $table->string('RELIGION', 60)->nullable()->after('CIVILSTATUS');
            }
            if (! Schema::hasColumn('tblapplicants', 'BLOOD_GROUP')) {
                $table->string('BLOOD_GROUP', 10)->nullable()->after('RELIGION');
            }
            if (! Schema::hasColumn('tblapplicants', 'NATIONALITY')) {
                $table->string('NATIONALITY', 80)->nullable()->after('BLOOD_GROUP');
            }
            if (! Schema::hasColumn('tblapplicants', 'PERMANENT_ADDRESS')) {
                $table->string('PERMANENT_ADDRESS', 255)->nullable()->after('ADDRESS');
            }
            if (! Schema::hasColumn('tblapplicants', 'EMERGENCY_CONTACT_NAME')) {
                $table->string('EMERGENCY_CONTACT_NAME', 120)->nullable()->after('CONTACTNO');
            }
            if (! Schema::hasColumn('tblapplicants', 'EMERGENCY_CONTACT_NO')) {
                $table->string('EMERGENCY_CONTACT_NO', 50)->nullable()->after('EMERGENCY_CONTACT_NAME');
            }
            if (! Schema::hasColumn('tblapplicants', 'EDUCATION_HISTORY')) {
                $table->longText('EDUCATION_HISTORY')->nullable()->after('DEGREE');
            }
            if (! Schema::hasColumn('tblapplicants', 'SKILLS')) {
                $table->text('SKILLS')->nullable()->after('EDUCATION_HISTORY');
            }
            if (! Schema::hasColumn('tblapplicants', 'EXPERIENCE_SUMMARY')) {
                $table->text('EXPERIENCE_SUMMARY')->nullable()->after('SKILLS');
            }
            if (! Schema::hasColumn('tblapplicants', 'PORTFOLIO_URL')) {
                $table->string('PORTFOLIO_URL', 255)->nullable()->after('EXPERIENCE_SUMMARY');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tblapplicants', function (Blueprint $table) {
            $columns = [
                'FATHER_NAME',
                'MOTHER_NAME',
                'RELIGION',
                'BLOOD_GROUP',
                'NATIONALITY',
                'PERMANENT_ADDRESS',
                'EMERGENCY_CONTACT_NAME',
                'EMERGENCY_CONTACT_NO',
                'EDUCATION_HISTORY',
                'SKILLS',
                'EXPERIENCE_SUMMARY',
                'PORTFOLIO_URL',
            ];

            $existing = array_filter($columns, fn ($col) => Schema::hasColumn('tblapplicants', $col));
            if ($existing) {
                $table->dropColumn($existing);
            }
        });
    }
};
