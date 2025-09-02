<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    use HasFactory;

    protected $table = 'comentarios';

    protected $fillable = [
        'postagem_id',
        'user_id',
        'comentario',
    ];

    public function postagem()
    {
        return $this->belongsTo(Postagem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
