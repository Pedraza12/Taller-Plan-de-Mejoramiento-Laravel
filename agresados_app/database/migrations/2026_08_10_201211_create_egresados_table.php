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
        Schema::create('egresados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 55);
            $table->date('fechanacimiento');
            $table->string('correo', 60);
            $table->string('direccion', 150);
            $table->string('telefono', 50);
            $table->string('nombreLK',50);
            $table->string('nombreFB',50);
            $table->string('linkFB',50);
            $table->string('twitter',50);
            $table->year('fechafinpregrado')->nullable();
            $table->LongText('modalidadgrado')->nullable();
            $table->foreignId('ciudad_id')->nullable()->constrained('ciudades')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('egresados');
    }
};
