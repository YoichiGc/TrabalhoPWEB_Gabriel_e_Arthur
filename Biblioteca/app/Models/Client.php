<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'photo'
    ];

    // Relacionamento 1:N - Um cliente pode ter vários empréstimos
    public function emprestimos()
    {
        return $this->hasMany(Emprestimo::class, 'client_id');
    }

    // Método para obter a URL da foto
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return Storage::url($this->photo);
        }
        return asset('images/default-client.png');
    }
}
