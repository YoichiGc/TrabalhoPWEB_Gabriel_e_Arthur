<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('restrict'); // Cliente (obrigatório)
            $table->date('data_emprestimo'); // Data do empréstimo (obrigatório)
            $table->date('data_devolucao')->nullable(); // Data de devolução (opcional)
            $table->date('data_prevista_devolucao'); // Data prevista para devolução (obrigatório)
            $table->enum('status', ['ativo', 'devolvido', 'atrasado'])->default('ativo'); // Status do empréstimo
            $table->text('observacoes')->nullable(); // Observações (opcional)
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('emprestimos');
    }
};
