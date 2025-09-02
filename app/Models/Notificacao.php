<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notificacao extends Model
{
    use HasFactory;

    protected $table = 'notificacoes';

    protected $fillable = [
        'user_id',
        'remetente_id',
        'tipo',
        'titulo',
        'mensagem',
        'dados',
        'lida',
        'lida_em'
    ];

    protected $casts = [
        'dados' => 'array',
        'lida' => 'boolean',
        'lida_em' => 'datetime'
    ];

    // Relacionamento com o usuário que recebe a notificação
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relacionamento com o usuário que causou a notificação
    public function remetente()
    {
        return $this->belongsTo(User::class, 'remetente_id');
    }

    // Marcar como lida
    public function marcarComoLida()
    {
        $this->update([
            'lida' => true,
            'lida_em' => now()
        ]);
    }

    // Scope para notificações não lidas
    public function scopeNaoLidas($query)
    {
        return $query->where('lida', false);
    }

    // Scope para notificações por tipo
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }
}
