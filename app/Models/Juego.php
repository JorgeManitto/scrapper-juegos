<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Juego extends Model
{
    protected $table = 'juegos';
    protected $primaryKey = 'sku';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'sku',
        'titulo',
        'plataforma',
        'tipo',
        'metascore',
        'rating',
        'rating_count',
        'link',
        'imagen',
    ];

    protected $casts = [
        'metascore'    => 'integer',
        'rating'       => 'decimal:1',
        'rating_count' => 'integer',
    ];

    /**
     * Relación: un juego tiene muchos precios (por región).
     */
    public function precios()
    {
        return $this->hasMany(Precio::class, 'sku', 'sku');
    }

    /**
     * Scope: filtrar por plataforma.
     */
    public function scopePlataforma($query, string $plataforma)
    {
        return $query->where('plataforma', 'LIKE', "%{$plataforma}%");
    }

    /**
     * Scope: filtrar por tipo (Game, DLC, Bundle…).
     */
    public function scopeTipo($query, string $tipo)
    {
        return $query->where('tipo', $tipo);
    }
}
