<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model About
 * 
 * OBJETIVO: Gerenciar informações sobre a consultoria/Shâmia
 * Tabela: abouts
 */
class About extends Model
{
    use HasFactory;

    /**
     * Campos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'title',
        'subtitle',
        'content',
        'profile_image',
        'gallery',
        'years_experience',
        'countries_count',
        'clients_count',
        'active',
    ];

    /**
     * Conversão automática de tipos
     * gallery: JSON → Array
     */
    protected $casts = [
        'gallery' => 'array',
        'active' => 'boolean',
        'years_experience' => 'integer',
        'countries_count' => 'integer',
        'clients_count' => 'integer',
    ];

    /**
     * Scope para buscar apenas registros ativos
     * 
     * Uso: About::active()->first()
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Método helper para pegar o primeiro registro ativo
     * 
     * Uso: About::getActive()
     */
    public static function getActive()
    {
        return self::active()->first();
    }
}

