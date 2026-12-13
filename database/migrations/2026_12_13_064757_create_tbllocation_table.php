<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbllocation', function (Blueprint $table) {
            $table->increments('LOCATIONID');
            $table->string('LOCATION', 150)->unique();
            $table->string('STATUS', 20)->default('active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbllocation');
    }
};