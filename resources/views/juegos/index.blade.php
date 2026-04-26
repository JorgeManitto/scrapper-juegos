<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Playxdigital — Catálogo de Juegos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        xb: {
                            dark:   '#0a0f0d',
                            card:   '#111916',
                            border: '#1e2e25',
                            green:  '#10b461',
                            lime:   '#7ee847',
                            muted:  '#6b8f7b',
                            light:  '#c8ded0',
                            gold:   '#f5b042',
                            ea:     '#ff4747',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');
        body { font-family: 'Space Grotesk', sans-serif; }
        .mono { font-family: 'JetBrains Mono', monospace; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0a0f0d; }
        ::-webkit-scrollbar-thumb { background: #1e2e25; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #10b461; }
        .row-hover { transition: background-color 0.15s ease; }
        .row-hover:hover { background-color: rgba(16,180,97,0.06); }
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none; margin: 0;
        }
        input[type="number"] { -moz-appearance: textfield; }
    </style>
</head>
<body class="bg-xb-dark text-xb-light min-h-screen">

    <header class="border-b border-xb-border">
        <div class="max-w-[1440px] mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-xb-green/20 flex items-center justify-center">
                    <img src="{{ asset('logoplayxweb.png') }}" alt="logo playxdigital">
                </div>
                <h1 class="text-xl font-bold tracking-tight">
                    Play<span class="text-xb-green">xdigital</span>
                </h1>
            </div>
            <span class="mono text-xs text-xb-muted">
                {{ $juegos->total() }} juegos en catálogo
                -
                Última actualización: {{ $ultimaActualizacion->format('d M Y H:i') }}
            </span>
        </div>
    </header>

    <main class="max-w-[1440px] mx-auto px-6 py-6">

        {{-- ── FILTROS ── --}}
        <form method="GET" action="{{ route('juegos.index') }}" class="mb-6 bg-xb-card/40 border border-xb-border rounded-xl p-4">

            <div class="flex flex-wrap items-end gap-3 mb-3">
                <div class="flex-1 min-w-[220px]">
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Buscar</label>
                    <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Nombre del juego…"
                        class="w-full bg-xb-dark border border-xb-border rounded-lg px-4 py-2.5 text-sm text-xb-light placeholder:text-xb-muted/50 focus:outline-none focus:border-xb-green/50 focus:ring-1 focus:ring-xb-green/20 transition">
                </div>

                <div class="min-w-[160px]">
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Plataforma</label>
                    <select name="plataforma" class="w-full bg-xb-dark border border-xb-border rounded-lg px-4 py-2.5 text-sm text-xb-light focus:outline-none focus:border-xb-green/50 transition">
                        <option value="">Todas</option>
                        @foreach($plataformas as $p)
                            <option value="{{ $p }}" {{ request('plataforma') === $p ? 'selected' : '' }}>{{ $p }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-[130px]">
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Tipo</label>
                    <select name="tipo" class="w-full bg-xb-dark border border-xb-border rounded-lg px-4 py-2.5 text-sm text-xb-light focus:outline-none focus:border-xb-green/50 transition">
                        <option value="">Todos</option>
                        @foreach($tipos as $t)
                            <option value="{{ $t }}" {{ request('tipo') === $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-[170px]">
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Tipo de descuento</label>
                    <select name="bonus" class="w-full bg-xb-dark border border-xb-border rounded-lg px-4 py-2.5 text-sm text-xb-light focus:outline-none focus:border-xb-green/50 transition">
                        <option value="">Todos</option>
                        <option value="regular" {{ request('bonus') === 'regular' ? 'selected' : '' }}>Descuento regular</option>
                        <option value="pass"    {{ request('bonus') === 'pass'    ? 'selected' : '' }}>Game Pass</option>
                    </select>
                </div>

                <div class="min-w-[110px]">
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Región</label>
                    <select name="region" class="w-full bg-xb-dark border border-xb-border rounded-lg px-4 py-2.5 text-sm text-xb-light mono uppercase focus:outline-none focus:border-xb-green/50 transition">
                        <option value="">Todas</option>
                        @foreach($regiones as $r)
                            <option value="{{ $r }}" {{ request('region') === $r ? 'selected' : '' }}>{{ strtoupper($r) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="min-w-[110px]">
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Moneda</label>
                    <select name="moneda" class="w-full bg-xb-dark border border-xb-border rounded-lg px-4 py-2.5 text-sm text-xb-light mono focus:outline-none focus:border-xb-green/50 transition">
                        <option value="">Todas</option>
                        @foreach($monedas as $m)
                            <option value="{{ $m }}" {{ request('moneda') === $m ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Precio</label>
                    <div class="flex items-center gap-1.5">
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-xb-muted/60 mono">$</span>
                            <input type="number" name="precio_min" value="{{ request('precio_min') }}" min="0" step="0.01" placeholder="min"
                                class="w-24 bg-xb-dark border border-xb-border rounded-lg pl-6 pr-2 py-2.5 text-sm mono text-xb-light placeholder:text-xb-muted/40 focus:outline-none focus:border-xb-green/50 transition">
                        </div>
                        <span class="text-xb-muted/40 text-xs">—</span>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs text-xb-muted/60 mono">$</span>
                            <input type="number" name="precio_max" value="{{ request('precio_max') }}" min="0" step="0.01" placeholder="max"
                                class="w-24 bg-xb-dark border border-xb-border rounded-lg pl-6 pr-2 py-2.5 text-sm mono text-xb-light placeholder:text-xb-muted/40 focus:outline-none focus:border-xb-green/50 transition">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-[10px] text-xb-muted mb-1.5 uppercase tracking-wider font-semibold">Descuento %</label>
                    <div class="flex items-center gap-1.5">
                        <div class="relative">
                            <input type="number" name="descuento_min" value="{{ request('descuento_min') }}" min="0" max="100" placeholder="min"
                                class="w-20 bg-xb-dark border border-xb-border rounded-lg pl-3 pr-6 py-2.5 text-sm mono text-xb-light placeholder:text-xb-muted/40 focus:outline-none focus:border-xb-green/50 transition">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-xb-muted/60 mono">%</span>
                        </div>
                        <span class="text-xb-muted/40 text-xs">—</span>
                        <div class="relative">
                            <input type="number" name="descuento_max" value="{{ request('descuento_max') }}" min="0" max="100" placeholder="max"
                                class="w-20 bg-xb-dark border border-xb-border rounded-lg pl-3 pr-6 py-2.5 text-sm mono text-xb-light placeholder:text-xb-muted/40 focus:outline-none focus:border-xb-green/50 transition">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-xb-muted/60 mono">%</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2 ml-auto">
                    <button type="submit" class="bg-xb-green hover:bg-xb-lime text-xb-dark font-semibold px-5 py-2.5 rounded-lg text-sm transition">
                        Filtrar
                    </button>
                    <a href="{{ route('juegos.index') }}" class="border border-xb-border hover:border-xb-muted text-xb-muted hover:text-xb-light px-4 py-2.5 rounded-lg text-sm transition">
                        Limpiar
                    </a>
                </div>
            </div>
        </form>

        {{-- ── TABLA ── --}}
        <div class="border border-xb-border rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-xb-card/80 border-b border-xb-border text-xs uppercase tracking-wider text-xb-muted">
                            <th class="text-left px-4 py-3 w-16"></th>
                            <th class="text-left px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['orden' => 'titulo', 'dir' => request('orden') === 'titulo' && request('dir') === 'asc' ? 'desc' : 'asc']) }}"
                                   class="hover:text-xb-green transition inline-flex items-center gap-1">
                                    Título
                                    @if(request('orden') === 'titulo')<span>{{ request('dir') === 'desc' ? '↓' : '↑' }}</span>@endif
                                </a>
                            </th>
                            <th class="text-left px-4 py-3">Plataforma</th>
                            <th class="text-left px-4 py-3">Tipo</th>
                            <th class="text-center px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['orden' => 'metascore', 'dir' => request('orden') === 'metascore' && request('dir') === 'desc' ? 'asc' : 'desc']) }}"
                                   class="hover:text-xb-green transition inline-flex items-center gap-1">
                                    Meta
                                    @if(request('orden') === 'metascore')<span>{{ request('dir') === 'desc' ? '↓' : '↑' }}</span>@endif
                                </a>
                            </th>
                            <th class="text-center px-4 py-3">
                                <a href="{{ request()->fullUrlWithQuery(['orden' => 'rating', 'dir' => request('orden') === 'rating' && request('dir') === 'desc' ? 'asc' : 'desc']) }}"
                                   class="hover:text-xb-green transition inline-flex items-center gap-1">
                                    Rating
                                    @if(request('orden') === 'rating')<span>{{ request('dir') === 'desc' ? '↓' : '↑' }}</span>@endif
                                </a>
                            </th>
                            <th class="text-center px-4 py-3">Región</th>
                            <th class="text-right px-4 py-3">Precio regular</th>
                            <th class="text-right px-4 py-3">Precio bonus</th>
                            <th class="text-center px-4 py-3 w-20">Link</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-xb-border/50">
                        @forelse($juegos as $juego)
                            @php
                                $precio = $juego->precios->first();

                                $metaColor = 'text-xb-muted';
                                if ($juego->metascore >= 75) $metaColor = 'text-xb-green';
                                elseif ($juego->metascore >= 50) $metaColor = 'text-yellow-400';
                                elseif ($juego->metascore !== null) $metaColor = 'text-red-400';

                                $bonusStyles = [
                                    'pass'     => ['bg' => 'bg-xb-green/15', 'text' => 'text-xb-green', 'ring' => 'ring-xb-green/30'],
                                    'ultimate' => ['bg' => 'bg-xb-green/20', 'text' => 'text-xb-lime',  'ring' => 'ring-xb-lime/30'],
                                    'gold'     => ['bg' => 'bg-xb-gold/15',  'text' => 'text-xb-gold',  'ring' => 'ring-xb-gold/30'],
                                    'ea'       => ['bg' => 'bg-xb-ea/15',    'text' => 'text-xb-ea',    'ring' => 'ring-xb-ea/30'],
                                ];
                                // tipo_bonus_key ya normaliza 'unknown' → 'pass'
                                $bonusKey   = $precio ? $precio->tipo_bonus_key : null;
                                $bonusStyle = $bonusStyles[$bonusKey] ?? ['bg' => 'bg-xb-border', 'text' => 'text-xb-muted', 'ring' => 'ring-xb-muted/30'];

                                $flags = ['us' => '🇺🇸', 'au' => '🇦🇺', 'gb' => '🇬🇧', 'ca' => '🇨🇦', 'de' => '🇩🇪', 'jp' => '🇯🇵', 'mx' => '🇲🇽', 'br' => '🇧🇷'];
                            @endphp

                            <tr class="row-hover">
                                <td class="px-4 py-3">
                                    @if($juego->imagen)
                                        <img src="{{ $juego->imagen }}" alt="{{ $juego->titulo }}"
                                             class="w-12 h-12 object-cover rounded-md border border-xb-border" loading="lazy">
                                    @else
                                        <div class="w-12 h-12 rounded-md bg-xb-card border border-xb-border flex items-center justify-center">
                                            <svg class="w-5 h-5 text-xb-muted/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-3 font-medium text-white max-w-[260px]">
                                    <span class="line-clamp-2">{{ $juego->titulo }}</span>
                                    <span class="block mono text-[11px] text-xb-muted/60 mt-0.5">{{ $juego->sku }}</span>
                                </td>

                                <td class="px-4 py-3 text-xb-muted text-xs">{{ $juego->plataforma ?? '—' }}</td>

                                <td class="px-4 py-3">
                                    @if($juego->tipo)
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-medium
                                            {{ $juego->tipo === 'Game' ? 'bg-xb-green/15 text-xb-green' :
                                               ($juego->tipo === 'Bundle' ? 'bg-purple-500/15 text-purple-400' :
                                               ($juego->tipo === 'DLC' ? 'bg-blue-500/15 text-blue-400' :
                                                'bg-xb-border text-xb-muted')) }}">
                                            {{ $juego->tipo }}
                                        </span>
                                    @else
                                        <span class="text-xb-muted/40">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if($juego->metascore)
                                        <span class="mono text-sm font-semibold {{ $metaColor }}">{{ $juego->metascore }}</span>
                                    @else
                                        <span class="text-xb-muted/40">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if($juego->rating)
                                        <span class="mono text-sm">{{ number_format($juego->rating, 1) }}</span>
                                        @if($juego->rating_count)
                                            <span class="text-[10px] text-xb-muted block">({{ number_format($juego->rating_count) }})</span>
                                        @endif
                                    @else
                                        <span class="text-xb-muted/40">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if($precio && $precio->region)
                                        <span class="inline-flex items-center gap-1 mono text-[11px] uppercase font-semibold text-xb-light">
                                            <span>{{ $flags[strtolower($precio->region)] ?? '🌐' }}</span>
                                            {{ $precio->region }}
                                        </span>
                                    @else
                                        <span class="text-xb-muted/40">—</span>
                                    @endif
                                </td>

                                {{-- PRECIO REGULAR --}}
                                <td class="px-4 py-3 text-right mono whitespace-nowrap">
                                    @if($precio)
                                        @if($precio->precio_descuento && $precio->precio_descuento < $precio->precio_original)
                                            <div class="flex flex-col items-end gap-0.5">
                                                <span class="line-through text-xb-muted/50 text-xs">
                                                    {{ $precio->moneda }} {{ number_format($precio->precio_original, 2) }}
                                                </span>
                                                <div class="flex items-center gap-1.5">
                                                    <span class="text-xb-lime font-semibold">
                                                        {{ $precio->moneda }} {{ number_format($precio->precio_descuento, 2) }}
                                                    </span>
                                                    @if($precio->porcentaje_descuento)
                                                        <span class="mono text-[10px] font-bold px-1.5 py-0.5 rounded bg-xb-lime/15 text-xb-lime">
                                                            {{ $precio->porcentaje_descuento }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        @elseif($precio->precio_original)
                                            <span class="text-xb-light">
                                                {{ $precio->moneda }} {{ number_format($precio->precio_original, 2) }}
                                            </span>
                                        @else
                                            <span class="text-xb-muted/40">—</span>
                                        @endif
                                    @else
                                        <span class="text-xb-muted/40">—</span>
                                    @endif
                                </td>

                                {{-- PRECIO BONUS --}}
                                <td class="px-4 py-3 text-right mono whitespace-nowrap">
                                    @if($precio && $precio->tipo_bonus)
                                        <div class="flex flex-col items-end gap-1">
                                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider px-1.5 py-0.5 rounded ring-1 {{ $bonusStyle['bg'] }} {{ $bonusStyle['text'] }} {{ $bonusStyle['ring'] }}">
                                                <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                                </svg>
                                                {{ $precio->tipo_bonus_label }}
                                            </span>
                                            <div class="flex items-center gap-1.5">
                                                @if($precio->es_bonus_free)
                                                    <span class="font-bold {{ $bonusStyle['text'] }}">FREE</span>
                                                @else
                                                    <span class="font-semibold {{ $bonusStyle['text'] }}">
                                                        {{ $precio->precio_bonus }}
                                                    </span>
                                                @endif
                                                @if($precio->porcentaje_bonus)
                                                    <span class="mono text-[10px] font-bold px-1.5 py-0.5 rounded {{ $bonusStyle['bg'] }} {{ $bonusStyle['text'] }}">
                                                        {{ $precio->porcentaje_bonus }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-xb-muted/40">—</span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-center">
                                    @if($juego->link)
                                        <a href="{{ $juego->link }}" target="_blank" rel="noopener"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-xb-card border border-xb-border hover:border-xb-green/50 hover:text-xb-green transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                            </svg>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-4 py-16 text-center text-xb-muted">
                                    <svg class="w-12 h-12 mx-auto mb-3 text-xb-muted/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    No se encontraron juegos con esos filtros.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($juegos->hasPages())
            <div class="mt-6 flex justify-center">
                {{ $juegos->links('vendor.pagination.tailwind') }}
            </div>
        @endif

    </main>

</body>
</html>