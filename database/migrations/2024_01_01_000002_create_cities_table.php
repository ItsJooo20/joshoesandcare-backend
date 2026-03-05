<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regencies', function (Blueprint $table) {
            $table->id();
            $table->string('type')->nullable();
            $table->string('regency');
            $table->string('province_code')->index();
            $table->string('regency_number');
            $table->string('code')->unique();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regencies');
    }
};
