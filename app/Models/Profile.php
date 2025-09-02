<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    protected $fillable = [
        'cliente_id',
        'photo',
        'gender',
        'birthDate',
        'about',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }
}
