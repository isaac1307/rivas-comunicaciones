@extends('layouts.app')

@section('title', 'Planes de Internet y Tarifas')

@section('content')
<!-- Header Sección Planes -->
<section class="py-5" style="background: linear-gradient(180deg, #0a1128 0%, #0d1838 100%); border-bottom: 1px solid rgba(255,255,255,0.06);">
    <div class="container py-3 text-center">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1_5 rounded-pill mb-3" style="background-color: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12);">
            <span class="status-dot"></span>
            <span class="text-light small fw-medium" style="font-size: 0.8125rem;">Tarifas Simétricas 1:1 • Sin Contratos Forzosos</span>
        </div>
        <h1 class="display-5 fw-extrabold text-white tracking-tight mb-2">Planes de Fibra Óptica Simétrica</h1>
        <p class="lead text-light opacity-80 mx-auto mb-0" style="max-width: 620px; font-size: 1.1rem; line-height: 1.7;">
            Misma velocidad de subida que de descarga con la menor latencia de la región. Elige el paquete ideal para tu hogar o negocio.
        </p>
    </div>
</section>

<!-- Catálogo de Planes -->
<div class="container py-5">
    <div class="row g-4 justify-content-center">
        @forelse ($planes as $plan)
            <div class="col-lg-4 col-md-6">
                <div class="card card-plan h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge-speed">
                            <i class="bi bi-speedometer2 me-1"></i> {{ $plan->velocidad_descarga }} Mbps Simétricos
                        </span>
                        <span class="badge bg-light text-secondary border small">Fibra FTTH</span>
                    </div>

                    <h3 class="fw-extrabold mb-1 text-dark fs-4">{{ $plan->nombre }}</h3>
                    <p class="text-muted small mb-3" style="min-height: 42px;">{{ $plan->descripcion ?: 'Conexión simétrica de fibra óptica dedicada de alta velocidad.' }}</p>

                    <!-- Tarifa Mensual -->
                    <div class="py-3 px-3 mb-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px solid var(--rc-border);">
                        <div class="d-flex justify-content-center align-items-baseline">
                            <span class="fs-5 fw-bold text-dark me-1">$</span>
                            <span class="display-6 fw-extrabold text-dark" style="font-variant-numeric: tabular-nums;">{{ number_format($plan->precio_mensual, 2) }}</span>
                            <span class="text-muted small ms-1">/ mes</span>
                        </div>
                        <span class="badge text-success small mt-1" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; font-weight: 600;">
                            Sin plazo forzoso • IVA incluido
                        </span>
                    </div>

                    <!-- Especificaciones Técnicas -->
                    <ul class="list-unstyled text-start small text-secondary mb-4 d-flex flex-column gap-2 flex-grow-1" style="font-size: 0.9rem;">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span><strong>{{ $plan->velocidad_descarga }} Mbps</strong> de descarga para streaming y juegos</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span><strong>{{ $plan->velocidad_carga }} Mbps</strong> de subida para videollamadas y backups</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Módem WiFi Doble Banda (2.4 & 5.0 GHz) incluido</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Navegación ilimitada sin tope de consumo</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill text-primary"></i>
                            <span>Soporte técnico preferente y local</span>
                        </li>
                    </ul>

                    @if ($plan->promociones->isNotEmpty())
                        <div class="p-3 rounded-3 small mb-3 text-start" style="background-color: #fffbeb; border: 1px solid #fde68a; color: #92400e;">
                            <i class="bi bi-tag-fill me-1"></i> <strong>Promoción disponible:</strong>
                            @foreach ($plan->promociones as $promo)
                                <div>• {{ $promo->titulo }}</div>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}" class="btn btn-brand-primary w-100 fw-semibold py-2_5 mt-auto">
                        <i class="bi bi-calendar-check me-1"></i> Contratar Este Plan
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="p-5 bg-white rounded-4 border">
                    <i class="bi bi-router text-muted display-3"></i>
                    <h4 class="mt-3 text-dark fw-bold">Actualizando catálogo de planes</h4>
                    <p class="text-muted small">Estamos configurando nuevas tarifas simétricas para ti.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
