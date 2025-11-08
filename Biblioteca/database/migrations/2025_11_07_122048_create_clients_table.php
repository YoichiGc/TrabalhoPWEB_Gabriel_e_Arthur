<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nome do cliente (obrigatório)
            $table->string('email')->unique(); // Email único (obrigatório)
            $table->string('phone')->nullable(); // Telefone (opcional)
            $table->string('address')->nullable(); // Endereço (opcional)
            $table->string('photo')->nullable(); // Foto do cliente (opcional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('clients');
    }
};
