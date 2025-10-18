<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); // Chave primária auto-increment
            $table->string('name'); // Nome da categoria (obrigatório)
            $table->text('description')->nullable(); // Descrição (opcional)
            $table->timestamps(); // created_at e updated_at automaticamente
        });
    }

   
    public function down()
    {
        Schema::dropIfExists('categories');
    }
};