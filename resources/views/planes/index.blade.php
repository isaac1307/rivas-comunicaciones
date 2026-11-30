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
            @php
                $is10 = $plan->velocidad_descarga == 10;
                $is20 = $plan->velocidad_descarga == 20;
                $is15 = !$is10 && !$is20;

                if ($is10) {
                    $cardClass = 'card-plan-emerald';
                    $speedBadgeStyle = 'background-color: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;';
                    $priceBg = 'linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%)';
                    $priceBorder = '#bbf7d0';
                    $priceColor = '#065f46';
                    $checkColor = '#10b981';
                    $btnClass = 'btn-theme-emerald';
                } elseif ($is20) {
                    $cardClass = 'card-plan-purple';
                    $speedBadgeStyle = 'background-color: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe;';
                    $priceBg = 'linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%)';
                    $priceBorder = '#ddd6fe';
                    $priceColor = '#5b21b6';
                    $checkColor = '#8b5cf6';
                    $btnClass = 'btn-theme-purple';
                } else {
                    $cardClass = 'card-plan-blue';
                    $speedBadgeStyle = 'background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;';
                    $priceBg = 'linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%)';
                    $priceBorder = '#bfdbfe';
                    $priceColor = '#1e40af';
                    $checkColor = '#2563eb';
                    $btnClass = 'btn-brand-primary';
                }
            @endphp
            <div class="col-lg-4 col-md-6">
                <div class="card card-plan {{ $cardClass }} h-100 p-4 d-flex flex-column position-relative">
                    @if ($is15)
                        <div class="position-absolute top-0 start-50 translate-middle">
                            <span class="badge rounded-pill px-3 py-1 text-white shadow-sm fw-semibold" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); font-size: 0.75rem; letter-spacing: 0.02em;">
                                <i class="bi bi-star-fill text-warning me-1"></i> Más Popular
                            </span>
                        </div>
                    @endif

                    <div class="mb-3 mt-1">
                        <span class="badge-speed" style="{{ $speedBadgeStyle }}">
                            <i class="bi bi-speedometer2 me-1"></i> {{ $plan->velocidad_descarga }} Mbps Simétricos
                        </span>
                    </div>

                    <h3 class="fw-extrabold mb-1 text-dark fs-4">{{ $plan->nombre }}</h3>
                    <p class="text-muted small mb-3" style="min-height: 42px;">{{ $plan->descripcion ?: 'Conexión simétrica de fibra óptica dedicada de alta velocidad.' }}</p>

                    <!-- Tarifa Mensual con Color Vibrante -->
                    <div class="py-3 px-3 mb-4 rounded-3 text-center" style="background: {{ $priceBg }}; border: 1px solid {{ $priceBorder }};">
                        <div class="d-flex justify-content-center align-items-baseline">
                            <span class="fs-5 fw-bold me-1" style="color: {{ $priceColor }};">$</span>
                            <span class="display-6 fw-extrabold" style="color: {{ $priceColor }}; font-variant-numeric: tabular-nums;">{{ number_format($plan->precio_mensual, 2) }}</span>
                            <span class="small ms-1" style="color: {{ $priceColor }}; opacity: 0.85;">/ mes</span>
                        </div>
                        <span class="small d-block mt-1" style="color: {{ $priceColor }}; opacity: 0.85; font-size: 0.775rem;">IVA incluido • Sin plazo forzoso</span>
                    </div>

                    <!-- Especificaciones Técnicas -->
                    <ul class="list-unstyled text-start small text-secondary mb-4 d-flex flex-column gap-2 flex-grow-1" style="font-size: 0.9rem;">
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: {{ $checkColor }};"></i>
                            <span><strong>{{ $plan->velocidad_descarga }} Mbps</strong> de descarga para streaming y juegos</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: {{ $checkColor }};"></i>
                            <span><strong>{{ $plan->velocidad_carga }} Mbps</strong> de subida para videollamadas y backups</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: {{ $checkColor }};"></i>
                            <span>Módem WiFi Doble Banda (2.4 & 5.0 GHz) incluido</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: {{ $checkColor }};"></i>
                            <span>Navegación ilimitada sin tope de consumo</span>
                        </li>
                        <li class="d-flex align-items-center gap-2">
                            <i class="bi bi-check-circle-fill" style="color: {{ $checkColor }};"></i>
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

                    <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}" class="btn {{ $btnClass }} w-100 fw-semibold py-2_5 mt-auto">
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
