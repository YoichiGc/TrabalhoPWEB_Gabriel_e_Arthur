<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Author extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'nationality',
        'birth_date',
        'biography',
        'photo'
    ];

 
    protected $casts = [
        'birth_date' => 'date', 
    ];

 
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Método para obter a URL da foto
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        return asset('images/default-author.png');
    }
}