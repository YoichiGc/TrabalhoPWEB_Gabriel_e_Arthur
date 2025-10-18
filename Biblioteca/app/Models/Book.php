<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

   

    protected $fillable = [
        'title',
        'isbn', 
        'publication_year',
        'pages',
        'description',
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
}