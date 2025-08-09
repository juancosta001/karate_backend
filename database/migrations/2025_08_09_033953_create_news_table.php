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
        Schema::create('news', function (Blueprint $table) {
            $table->id();
            $table->string('title');           // Título de la noticia
            $table->text('content');           // Contenido de la noticia
            $table->integer('order')->default(0); // Orden para mostrar las noticias
            $table->enum('status', ['active', 'inactive'])->default('active'); // Estado de la noticia
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('news');
    }
};
