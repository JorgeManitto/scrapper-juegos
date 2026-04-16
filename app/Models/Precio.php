<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Precio extends Model
{
    protected $table = 'precios';
    public $timestamps = false;

    /**
     * Valores de tipo_bonus que se consideran Game Pass.
     * Útil para queries: Precio::whereIn('tipo_bonus', Precio::GAME_PASS_TYPES).
     */
    public const GAME_PASS_TYPES = ['pass', 'unknown'];

    protected $fillable = [
        'sku',
        'region',
        'moneda',
        'precio_original',
        'precio_descuento',
        'porcentaje_descuento',
        'tipo_bonus',
        'precio_bonus',
        'porcentaje_bonus',
        'fecha_fin_oferta',
        'precio_valido_hasta',
        'fecha_scrape',
    ];

    protected $casts = [
        'precio_original'     => 'decimal:2',
        'precio_descuento'    => 'decimal:2',
        'precio_valido_hasta' => 'date',
        'fecha_scrape'        => 'datetime',
    ];

    /**
     * Relación: un precio pertenece a un juego.
     */
    public function juego()
    {
        return $this->belongsTo(Juego::class, 'sku', 'sku');
    }

    /**
     * Accessor: nombre legible del tipo de bonus.
     * 'unknown' se normaliza a Game Pass.
     */
    public function getTipoBonusLabelAttribute(): ?string
    {
        if (!$this->tipo_bonus) return null;

        return match (strtolower($this->tipo_bonus)) {
            'pass', 'unknown' => 'Game Pass',
            'ultimate'        => 'GP Ultimate',
            'gold'            => 'Gold',
            'ea'              => 'EA Play',
            default           => ucfirst($this->tipo_bonus),
        };
    }

    /**
     * Accessor: clave normalizada para mapear estilos en la vista.
     * 'unknown' → 'pass'.
     */
    public function getTipoBonusKeyAttribute(): ?string
    {
        if (!$this->tipo_bonus) return null;

        $key = strtolower($this->tipo_bonus);
        return $key === 'unknown' ? 'pass' : $key;
    }

    /**
     * Accessor: indica si el bonus hace que sea gratis.
     */
    public function getEsBonusFreeAttribute(): bool
    {
        return $this->precio_bonus
            && stripos($this->precio_bonus, 'free') !== false;
    }
}