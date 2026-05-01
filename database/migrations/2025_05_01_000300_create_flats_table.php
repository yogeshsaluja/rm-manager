<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('building_id')->constrained()->cascadeOnDelete();
            $table->string('unit_code');
            $table->string('status', 16)->default('vacant');
            $table->timestamps();

            $table->unique(['building_id', 'unit_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flats');
    }
};
