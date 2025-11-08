<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    use HasFactory;

   

    protected $fillable = [
        'title',
        'isbn', 
        'publication_year',
        'pages',
        'description',
        'image',
        'author_id',      
        'category_id'     
    ];


    protected $casts = [
        'publication_year' => 'integer', 
        'pages' => 'integer',          
    ];


    public function author()
    {
        return $this->belongsTo(Author::class);
    }


    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relacionamento N:N - Um livro pode estar em vários empréstimos
    public function emprestimos()
    {
        return $this->belongsToMany(Emprestimo::class, 'emprestimo_livro', 'book_id', 'emprestimo_id')->withTimestamps();
    }

    // Método para obter a URL da imagem
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        }
        return asset('images/default-book.png');
    }
}