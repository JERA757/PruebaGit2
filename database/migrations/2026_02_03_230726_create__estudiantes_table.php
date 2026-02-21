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
        Schema::create('_estudiantes', function (Blueprint $table) {
            $table->id();
            $table->string('Nombre'); 
            $table->string('Correo');
            $table->string('Telefono');
            $table->string('Idioma(s)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('_estudiantes');
    }
};
