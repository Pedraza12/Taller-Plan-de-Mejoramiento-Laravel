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
        Schema::create('areaconocimientoegresados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('areaconocimiento_id')->constrained('areaconocimientos')->onDelete('cascade');
            $table->foreignId('egresado_id')->constrained('egresados')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('areaconocimientoegresados');
    }
};
