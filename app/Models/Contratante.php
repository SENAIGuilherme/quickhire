<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contratante extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'company',
        'cnpj',
        'role',
        'department',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
