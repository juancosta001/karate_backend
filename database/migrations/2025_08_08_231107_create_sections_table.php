<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
        public function up()
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // Título de la sección (Ej: Noticias, Senseis)
            $table->text('content'); // Contenido de la sección
            $table->integer('order')->default(0); // Orden para mostrar las secciones
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
