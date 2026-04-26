<?php

namespace App\Http\Controllers;

use App\Models\Juego;
use App\Models\Precio;
use Illuminate\Http\Request;

class JuegoController extends Controller
{
    /**
     * Listado de juegos con búsqueda, filtros y paginación.
     */
    public function index(Request $request)
    {
        // Eager loading: solo los precios que coinciden con los filtros activos
        $query = Juego::query()->with(['precios' => function ($q) use ($request) {
            $this->aplicarFiltrosPrecios($q, $request);
            $q->orderByDesc('fecha_scrape');
        }]);

        if ($request->filled('buscar')) {
            $query->where('titulo', 'LIKE', '%' . $request->buscar . '%');
        }

        if ($request->filled('plataforma')) {
            $query->where('plataforma', 'LIKE', '%' . $request->plataforma . '%');
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($this->hayFiltrosPrecio($request)) {
            $query->whereHas('precios', function ($q) use ($request) {
                $this->aplicarFiltrosPrecios($q, $request);
            });
        }

        // Ordenamiento
        $orden = $request->input('orden', 'titulo');
        $dir   = $request->input('dir', 'asc');
        $columnasPermitidas = ['titulo', 'metascore', 'rating', 'rating_count', 'plataforma', 'tipo'];

        if (in_array($orden, $columnasPermitidas)) {
            $query->orderBy($orden, $dir === 'desc' ? 'desc' : 'asc');
        }

        $juegos = $query->paginate(20)->appends($request->query());

        $plataformas = Juego::select('plataforma')->distinct()->whereNotNull('plataforma')->pluck('plataforma');
        $tipos       = Juego::select('tipo')->distinct()->whereNotNull('tipo')->pluck('tipo');
        $regiones    = Precio::select('region')->distinct()->whereNotNull('region')->orderBy('region')->pluck('region');
        $monedas     = Precio::select('moneda')->distinct()->whereNotNull('moneda')->orderBy('moneda')->pluck('moneda');

        $ultimaActualizacion = Precio::orderByDesc('fecha_scrape')->value('fecha_scrape');
        return view('juegos.index', compact('juegos', 'plataformas', 'tipos', 'regiones', 'monedas', 'ultimaActualizacion'));
    }

    private function hayFiltrosPrecio(Request $request): bool
    {
        return $request->filled('bonus')
            || $request->filled('precio_min')
            || $request->filled('precio_max')
            || $request->filled('descuento_min')
            || $request->filled('descuento_max')
            || $request->filled('region')
            || $request->filled('moneda');
    }

    /**
     * Aplica todos los filtros sobre un query de precios.
     * Se usa tanto para el whereHas como para el eager load.
     */
    private function aplicarFiltrosPrecios($q, Request $request): void
    {
        if ($request->filled('region')) {
            $q->where('region', $request->region);
        }

        if ($request->filled('moneda')) {
            $q->where('moneda', $request->moneda);
        }

        // Tipo de descuento:
        //   'regular' → sin bonus (tipo_bonus IS NULL) y con precio_descuento
        //   'pass'    → Game Pass (tipo_bonus IN ('pass', 'unknown'))
        if ($request->bonus === 'regular') {
            $q->whereNull('tipo_bonus')
              ->whereNotNull('precio_descuento');
        } elseif ($request->bonus === 'pass') {
            $q->whereIn('tipo_bonus', Precio::GAME_PASS_TYPES);
        }

        if ($request->filled('precio_min')) {
            $q->whereRaw(
                'COALESCE(precio_descuento, precio_original) >= ?',
                [(float) $request->precio_min]
            );
        }
        if ($request->filled('precio_max')) {
            $q->whereRaw(
                'COALESCE(precio_descuento, precio_original) <= ?',
                [(float) $request->precio_max]
            );
        }

        if ($request->filled('descuento_min')) {
            $q->whereRaw(
                'ABS(CAST(REPLACE(porcentaje_descuento, "%", "") AS SIGNED)) >= ?',
                [(int) $request->descuento_min]
            );
        }
        if ($request->filled('descuento_max')) {
            $q->whereRaw(
                'ABS(CAST(REPLACE(porcentaje_descuento, "%", "") AS SIGNED)) <= ?',
                [(int) $request->descuento_max]
            );
        }
    }
}