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
        Schema::create('empresaegresados', function (Blueprint $table) {
            $table->id();
            $table->string('esactual', 5)->nullable();
            $table->string('areaempresa', 50)->nullable();
            $table->ForeignId('empresa_id')->constrained('empresas')->onDelete('cascade');
            $table->ForeignId('egresado_id')->constrained('egresados')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresaegresados');
    }
};
