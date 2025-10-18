<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id(); // Chave primária auto-increment
            $table->string('title'); // Título do livro (obrigatório)
            $table->string('isbn')->unique(); // ISBN único (obrigatório e único)
            $table->integer('publication_year'); // Ano de publicação (obrigatório)
            $table->integer('pages'); // Número de páginas (obrigatório)
            $table->text('description')->nullable(); // Descrição (opcional)
            
            $table->foreignId('author_id')->constrained()->onDelete('restrict');
        
            $table->foreignId('category_id')->constrained()->onDelete('restrict');
            
            $table->timestamps(); 
        });
    }


    public function down()
    {
        Schema::dropIfExists('books');
    }
};