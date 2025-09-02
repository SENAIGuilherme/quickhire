<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaga extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descricao',
        'empresa',
        'localizacao',
        'nivel',
        'tipo_contrato',
        'salario_min',
        'salario_max',
        'regime_trabalho',
        'beneficios',
        'requisitos',
        'data_limite',
        'status',
        'skills',
        'visualizacoes',
        'aplicacoes',
        'rejeicoes',
        'qualificados',
        'user_id',
        'contratante_id',
    ];

    protected $casts = [
        'skills' => 'array',
        'salario_min' => 'decimal:2',
        'salario_max' => 'decimal:2',
        'data_limite' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relacionamento com o usuário que criou a vaga
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relacionamento com o contratante
     */
    public function contratante()
    {
        return $this->belongsTo(Contratante::class);
    }

    /**
     * Relacionamento com as candidaturas
     */
    public function candidaturas()
    {
        return $this->hasMany(\App\Models\Candidatura::class);
    }

    /**
     * Accessor para formatar o salário
     */
    public function getSalarioFormatadoAttribute()
    {
        if ($this->salario_min && $this->salario_max) {
            return 'R$ ' . number_format($this->salario_min, 2, ',', '.') . ' - R$ ' . number_format($this->salario_max, 2, ',', '.');
        } elseif ($this->salario_min) {
            return 'A partir de R$ ' . number_format($this->salario_min, 2, ',', '.');
        } elseif ($this->salario_max) {
            return 'Até R$ ' . number_format($this->salario_max, 2, ',', '.');
        }
        return 'A combinar';
    }

    /**
     * Accessor para formatar a data de criação
     */
    public function getDataFormatadaAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Accessor para verificar se a vaga está ativa
     */
    public function getAtivaAttribute()
    {
        return $this->status === 'ativa';
    }

    /**
     * Scope para vagas ativas
     */
    public function scopeAtivas($query)
    {
        return $query->where('status', 'ativa');
    }

    /**
     * Scope para vagas de um contratante específico
     */
    public function scopeDoContratante($query, $contratanteId)
    {
        return $query->where('contratante_id', $contratanteId);
    }

    public function getTotalCandidatosAttribute()
    {
        return $this->candidaturas()->count();
    }
}
