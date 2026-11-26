<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('dni', 8)->unique();
            $table->string('nombres');
            $table->string('apellidos');
            $table->enum('tipo', ['Estudiante', 'Docente']);
            $table->string('email')->unique();
            $table->string('telefono')->nullable();
            $table->string('grado_seccion')->nullable();
            $table->string('foto_url')->nullable();
            $table->enum('estado', ['Activo', 'Sancionado'])->default('Activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};