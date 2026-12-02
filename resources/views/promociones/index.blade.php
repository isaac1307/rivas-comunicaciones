@extends('layouts.app')

@section('title', 'Promociones Vigentes')

@section('content')
<section class="rivas-page-header-light">
    <div class="container">
        <span class="rivas-kicker mb-2">Ofertas Especiales</span>
        <h1 class="rivas-h1 mb-3">Promociones y Descuentos Activos</h1>
        <p class="text-slate mb-0" style="max-width: 640px;">
            Aprovecha nuestros paquetes con beneficios exclusivos en instalación y mensualidades reducidas.
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        @forelse ($promociones as $promo)
            <div class="col-lg-4 col-md-6">
                <div class="rivas-surface h-100 overflow-hidden d-flex flex-column">
                    <div class="p-4" style="background-color: var(--rivas-midnight); border-bottom: 1px solid var(--rivas-dark-surface);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="d-inline-flex align-items-center gap-2 small fw-semibold" style="color: var(--rivas-green);">
                                <span class="status-dot"></span> Vigente
                            </span>
                            <span class="font-monospace small" style="color: #94A3B8;">
                                {{ $promo->fecha_vencimiento->format('d/m/Y') }}
                            </span>
                        </div>
                        <h3 class="rivas-h3 text-white mb-0">{{ $promo->titulo }}</h3>
                    </div>

                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <p class="rivas-text-secondary mb-4">{{ $promo->descripcion }}</p>

                        <div class="mb-4">
                            <span class="rivas-text-secondary fw-semibold text-dark d-block mb-2">Planes participantes:</span>
                            @if ($promo->planes->isNotEmpty())
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($promo->planes as $p)
                                        <span class="badge py-2 px-3 fw-medium" style="background-color: var(--rivas-arctic); color: var(--rivas-obsidian); border: 1px solid var(--rivas-border);">
                                            {{ $p->nombre }} · ${{ number_format($p->precio_mensual, 2) }}/mes
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="badge py-2 px-3 fw-medium" style="background-color: var(--rivas-arctic); color: var(--rivas-slate); border: 1px solid var(--rivas-border);">
                                    Aplica en todos los planes
                                </span>
                            @endif
                        </div>

                        <div class="mt-auto pt-3 border-top">
                            <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary w-100">
                                Contratar con esta Promoción <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="rivas-surface p-5">
                    <i class="bi bi-tags text-slate display-4"></i>
                    <h3 class="rivas-h3 mt-3">No hay promociones activas por el momento</h3>
                    <p class="rivas-text-secondary mb-3">Vuelve pronto para consultar nuestras nuevas ofertas de temporada.</p>
                    <a href="{{ route('planes.index') }}" class="btn btn-outline-primary">Ver Planes Estándar</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
