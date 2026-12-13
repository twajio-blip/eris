<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tblevent', function (Blueprint $table) {
            $table->increments('EVENTID');
            $table->string('TITLE', 200);
            $table->string('CATEGORY', 100)->default('Job Circular'); // e.g. Job Circular, Job Fair, Seminar, Notice
            $table->string('SUMMARY', 300)->nullable();
            $table->longText('DESCRIPTION');
            $table->string('IMAGE_PATH', 255)->nullable();
            $table->string('LOCATION', 150)->nullable();
            $table->dateTime('EVENT_DATE')->nullable();
            $table->dateTime('END_DATE')->nullable();
            $table->string('STATUS', 20)->default('active'); // active | deactive
            $table->dateTime('CREATED_AT')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tblevent');
    }
};