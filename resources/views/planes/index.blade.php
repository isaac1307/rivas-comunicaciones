@extends('layouts.app')

@section('title', 'Planes de Internet y Tarifas')

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Fibra Óptica Simétrica</span>
        <h1>Planes de internet para tu casa o negocio</h1>
        <p>
            Misma velocidad de subida y bajada, módem WiFi doble banda incluido y precios finales con IVA. Sin contratos forzosos.
        </p>
    </div>
    <div class="rivas-page-banner-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 42" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,14 C360,16 960,42 1220,30 C1320,25 1385,10 1440,0 L1440,42 L0,42 Z" fill="#EAEEF4"/>
        </svg>
    </div>
</section>

<div class="container py-5">
    @php
        $maxVelocidad = max(1, (int) ($planes->max('velocidad_descarga') ?? 30));
    @endphp

    <div class="row g-4 justify-content-center align-items-stretch">
        @forelse ($planes as $index => $plan)
            @php
                $is10 = $plan->velocidad_descarga == 10;
                $is20 = $plan->velocidad_descarga == 20;
                $isFeatured = !$is10 && !$is20;
                $precioEntero = fmod((float) $plan->precio_mensual, 1.0) == 0.0
                    ? number_format($plan->precio_mensual, 0)
                    : number_format($plan->precio_mensual, 2);
                $meterPct = max(28, min(100, (int) round(($plan->velocidad_descarga / $maxVelocidad) * 100)));
            @endphp
            <div class="col-lg-4 col-md-6 rivas-scroll-item" style="transition-delay: {{ $index * 80 }}ms;">
                <div class="plan-box {{ $isFeatured ? 'is-featured' : '' }}">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="plan-name-label">{{ $plan->nombre }}</span>
                        @if ($isFeatured)
                            <span class="plan-tag">Más elegido</span>
                        @endif
                    </div>

                    <div class="plan-speed-row">
                        <span class="plan-speed">{{ $plan->velocidad_descarga }}</span>
                        <span class="plan-speed-unit">Mbps simétricos</span>
                    </div>

                    <div class="plan-meter" aria-hidden="true">
                        <div class="plan-meter-fill" style="--meter-pct: {{ $meterPct }}%;"></div>
                    </div>

                    <p class="mb-0" style="font-size: 0.9rem; color: {{ $isFeatured ? '#B8CCE2' : 'var(--rivas-muted)' }};">
                        {{ $plan->descripcion ?: 'Conexión simétrica de fibra óptica dedicada de alta velocidad.' }}
                    </p>

                    <div class="plan-price-wrap">
                        <div class="d-flex align-items-baseline gap-1">
                            <span class="plan-price">${{ $precioEntero }}</span>
                            <span style="font-size: 0.9rem; color: {{ $isFeatured ? '#B8CCE2' : 'var(--rivas-muted)' }};">/ mes</span>
                        </div>
                        <div style="font-size: 0.8rem; margin-top: 0.25rem; color: {{ $isFeatured ? '#93B0D0' : '#7A8B9E' }};">
                            MXN · IVA incluido · Sin plazo forzoso
                        </div>
                    </div>

                    <ul class="plan-list flex-grow-1">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>{{ $plan->velocidad_descarga }} Mbps bajada y {{ $plan->velocidad_carga }} Mbps subida</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Módem WiFi doble banda (2.4 y 5 GHz) incluido</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Navegación ilimitada sin reducción de velocidad</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Soporte técnico directo en tu comunidad</span>
                        </li>
                    </ul>

                    @if ($plan->promociones->isNotEmpty())
                        <div class="p-3 rounded-3 mb-3" style="font-size: 0.84rem; background-color: {{ $isFeatured ? 'rgba(132, 198, 12, 0.14)' : '#F2F7E9' }}; color: {{ $isFeatured ? '#E6F5C8' : '#355400' }}; border: 1px solid {{ $isFeatured ? 'rgba(132, 198, 12, 0.35)' : '#D5E7B5' }};">
                            <strong class="d-block mb-1"><i class="bi bi-tag-fill me-1"></i>Promoción disponible:</strong>
                            @foreach ($plan->promociones as $promo)
                                <div>{{ $promo->titulo }}</div>
                            @endforeach
                        </div>
                    @endif

                    <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}"
                       class="btn {{ $isFeatured ? 'btn-brand-lime' : 'btn-brand-primary' }} btn-plan-pill w-100 mt-auto">
                        Contratar {{ $plan->nombre }} <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rivas-card p-5 text-center">
                    <h3 class="rivas-h3 mb-2">Actualizando catálogo de planes</h3>
                    <p class="rivas-text-secondary mb-0">Escríbenos al 954 124 4399 para conocer las tarifas disponibles en tu comunidad.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="rivas-card p-4 p-md-5 mt-5 rivas-scroll-item">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h3 class="h4 fw-bold mb-1">¿Dudas sobre qué velocidad necesita tu casa o negocio?</h3>
                <p class="rivas-text-secondary mb-0">
                    Cuéntanos cuántos dispositivos conectan y te recomendamos el paquete exacto sin hacerte pagar de más.
                </p>
            </div>
            <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                <a href="https://wa.me/529541244399?text=Hola,%20me%20gustar%C3%ADa%20asesor%C3%ADa%20para%20elegir%20un%20plan%20de%20internet."
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-brand-primary btn-pill">
                    <i class="bi bi-whatsapp" style="color: var(--rivas-lime);"></i> Asesoría por WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
