<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Emprestimo extends Model
{
    use HasFactory;

    protected $table = 'emprestimos';

    protected $fillable = [
        'client_id',
        'data_emprestimo',
        'data_devolucao',
        'data_prevista_devolucao',
        'status',
        'observacoes'
    ];

    protected $casts = [
        'data_emprestimo' => 'date',
        'data_devolucao' => 'date',
        'data_prevista_devolucao' => 'date',
    ];

    // Relacionamento N:1 - Um empréstimo pertence a um cliente
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    // Relacionamento N:N - Um empréstimo pode ter vários livros
    public function books()
    {
        return $this->belongsToMany(Book::class, 'emprestimo_livro', 'emprestimo_id', 'book_id')->withTimestamps();
    }
}
