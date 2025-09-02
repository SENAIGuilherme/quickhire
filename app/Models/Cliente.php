<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cpf',
        'phone',
        'cep',
        'state',
        'city',
        'street',
        'number',
        'complement',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function candidato()
    {
        return $this->hasOne(Candidato::class);
    }

    public function contratante()
    {
        return $this->hasOne(Contratante::class);
    }

    public function profile()
    {
        return $this->hasOne(Profile::class, 'cliente_id');
    }
}
