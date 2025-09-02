<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'type',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relacionamento: Um usuário pode ser um cliente
    public function cliente()
    {
        return $this->hasOne(Cliente::class);
    }

    // Relacionamento: Um usuário pode ser um admin
    public function admin()
    {
        return $this->hasOne(Admin::class);
    }

    // Relacionamento: Um usuário pode ser um candidato (através do cliente)
    public function candidato()
    {
        return $this->hasOneThrough(Candidato::class, Cliente::class);
    }

    // Relacionamento: Um usuário pode ser um contratante (através do cliente)
    public function contratante()
    {
        return $this->hasOneThrough(Contratante::class, Cliente::class);
    }

    // Relacionamento: Um usuário pode ter várias postagens
    public function postagens()
    {
        return $this->hasMany(Postagem::class);
    }

    // Relacionamento: Um usuário pode ter várias notificações
    public function notificacoes()
    {
        return $this->hasMany(Notificacao::class);
    }

    // Relacionamento: Um usuário pode enviar várias notificações
    public function notificacoesEnviadas()
    {
        return $this->hasMany(Notificacao::class, 'remetente_id');
    }

    // Relacionamentos de conexões
    public function amizadesEnviadas()
    {
        return $this->hasMany(\App\Models\Amizade::class, 'user_id');
    }

    public function amizadesRecebidas()
    {
        return $this->hasMany(\App\Models\Amizade::class, 'amigo_id');
    }

    // Conexões aceitas (apenas enviados)
    public function amigos()
    {
        return $this->belongsToMany(User::class, 'amizades', 'user_id', 'amigo_id')
            ->wherePivot('status', 'aceito');
    }

    // Todas as conexões aceitas (enviados e recebidos)
    public function allAmigos()
    {
        $enviados = $this->belongsToMany(User::class, 'amizades', 'user_id', 'amigo_id')
            ->wherePivot('status', 'aceito');
        $recebidos = $this->belongsToMany(User::class, 'amizades', 'amigo_id', 'user_id')
            ->wherePivot('status', 'aceito');
        return $enviados->get()->merge($recebidos->get())->unique('id');
    }
}
