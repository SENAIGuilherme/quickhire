<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Postagem extends Model
{

    /**
     * Relacionamento com comentários
     */
    public function comentarios()
    {
        return $this->hasMany(\App\Models\Comentario::class);
    }

    /**
     * Relacionamento com likes
     */
    public function likes()
    {
        return $this->hasMany(\App\Models\Like::class);
    }
    use HasFactory;

    protected $table = 'postagens';

    protected $fillable = [
        'user_id',
        'titulo',
        'descricao',
        'autor_tipo',
        'imagem',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com o usuário que criou a postagem
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor para obter o nome do autor
     */
    public function getAutorNomeAttribute()
    {
        return $this->user ? $this->user->name : 'Usuário';
    }

    /**
     * Accessor para obter a foto do autor
     */
    public function getAutorFotoAttribute()
    {
        if ($this->user && $this->user->cliente && $this->user->cliente->profile && $this->user->cliente->profile->photo) {
            return asset('storage/' . $this->user->cliente->profile->photo);
        }
        return null;
    }

    /**
     * Accessor para obter as iniciais do autor
     */
    public function getAutorIniciaisAttribute()
    {
        if ($this->user && $this->user->name) {
            return strtoupper(collect(explode(' ', $this->user->name))->map(fn($n) => $n[0])->implode(''));
        }
        return 'U';
    }

    /**
     * Accessor para formatar a data de criação
     */
    public function getDataFormatadaAttribute()
    {
        return $this->created_at->diffForHumans();
    }
}
