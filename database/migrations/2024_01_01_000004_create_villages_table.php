<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->string('postal_code')->nullable();
            $table->string('village');
            $table->string('province_code')->index();
            $table->string('regency_code')->index();
            $table->string('district_code');
            $table->string('village_code');
            $table->string('full_village_code')->unique();
            $table->string('district_full_code')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('villages');
    }
};
