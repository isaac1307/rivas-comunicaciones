@extends('layouts.app')

@section('title', 'Planes de Internet y Tarifas')

@section('content')
<section class="rivas-page-header-light">
    <div class="container">
        <span class="rivas-kicker mb-2">Tarifas Simétricas 1:1</span>
        <h1 class="rivas-h1 mb-3">Planes de Fibra Óptica Simétrica</h1>
        <p class="text-slate mb-0" style="max-width: 640px;">
            Misma velocidad de subida que de descarga con la menor latencia de la región. Elige el paquete ideal para tu hogar o negocio.
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 justify-content-center align-items-stretch">
        @forelse ($planes as $plan)
            @php
                $is10 = $plan->velocidad_descarga == 10;
                $is20 = $plan->velocidad_descarga == 20;
                $isFeatured = !$is10 && !$is20;
            @endphp
            <div class="col-lg-4 col-md-6">
                <div class="rivas-plan-card {{ $isFeatured ? 'rivas-plan-featured' : '' }} h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-semibold" style="font-size: 0.875rem; color: var(--rivas-blue);">
                            {{ $plan->velocidad_descarga }} Mbps Simétricos
                        </span>
                        @if ($isFeatured)
                            <span class="badge px-2 py-1 fw-semibold" style="background-color: #EAF2FF; color: var(--rivas-blue); font-size: 0.75rem;">
                                Más Popular
                            </span>
                        @endif
                    </div>

                    <h3 class="rivas-h3 mb-2">{{ $plan->nombre }}</h3>
                    <p class="rivas-text-secondary mb-4" style="min-height: 44px;">
                        {{ $plan->descripcion ?: 'Conexión simétrica de fibra óptica dedicada de alta velocidad.' }}
                    </p>

                    <!-- Tarifa Mensual Grande -->
                    <div class="py-3 mb-4" style="border-top: 1px solid var(--rivas-border); border-bottom: 1px solid var(--rivas-border);">
                        <div class="d-flex align-items-baseline gap-1">
                            <span class="fs-4 fw-bold text-dark">$</span>
                            <span class="fw-bold text-dark" style="font-size: 2.75rem; line-height: 1; font-variant-numeric: tabular-nums;">{{ number_format($plan->precio_mensual, 2) }}</span>
                            <span class="rivas-text-secondary">/ mes</span>
                        </div>
                        <span class="rivas-text-secondary d-block mt-1">MXN · IVA incluido · Sin plazo forzoso</span>
                    </div>

                    <!-- Especificaciones -->
                    <ul class="list-unstyled text-start rivas-text-secondary mb-4 d-flex flex-column gap-2 flex-grow-1">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-primary fs-5"></i>
                            <span><strong class="text-dark">{{ $plan->velocidad_descarga }} Mbps</strong> de descarga para streaming y juegos</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-primary fs-5"></i>
                            <span><strong class="text-dark">{{ $plan->velocidad_carga }} Mbps</strong> de subida para videollamadas y respaldos</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-primary fs-5"></i>
                            <span>Módem WiFi Doble Banda (2.4 y 5.0 GHz) incluido</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-primary fs-5"></i>
                            <span>Navegación ilimitada sin tope de consumo</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check2 text-primary fs-5"></i>
                            <span>Soporte técnico preferente y local</span>
                        </li>
                    </ul>

                    @if ($plan->promociones->isNotEmpty())
                        <div class="p-3 rounded-2 rivas-text-secondary mb-3 text-start" style="background-color: var(--rivas-arctic); border: 1px solid var(--rivas-border);">
                            <strong class="text-dark"><i class="bi bi-tag me-1 text-primary"></i>Promoción disponible:</strong>
                            @foreach ($plan->promociones as $promo)
                                <div>• {{ $promo->titulo }}</div>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}" class="btn {{ $isFeatured ? 'btn-brand-primary' : 'btn-outline-primary' }} w-100 mt-auto">
                        Contratar Este Plan <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="rivas-surface p-5">
                    <i class="bi bi-router text-slate display-4"></i>
                    <h3 class="rivas-h3 mt-3">Actualizando catálogo de planes</h3>
                    <p class="rivas-text-secondary mb-0">Estamos configurando nuevas tarifas simétricas para ti.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
