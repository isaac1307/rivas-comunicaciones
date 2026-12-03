@extends('layouts.app')

@section('title', 'Internet de Fibra Óptica Simétrica - Rivas Comunicaciones')

@push('styles')
<style>
    /* =========================================================
       HERO CINEMATOGRÁFICO OSCURO (#090D12)
       ========================================================= */
    .rivas-hero {
        position: relative;
        min-height: 660px;
        background-color: var(--rivas-obsidian);
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .hero-slider,
    .hero-slider .carousel-inner,
    .hero-slider .carousel-item {
        position: absolute !important;
        inset: 0;
        width: 100% !important;
        height: 100% !important;
    }

    .hero-slider .carousel-item img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        object-position: center !important;
        display: block !important;
    }

    /* Scrim monocromático limpio sin degradados multicolor */
    .rivas-hero-scrim {
        position: absolute;
        inset: 0;
        background: linear-gradient(95deg, rgba(9, 13, 18, 0.92) 0%, rgba(9, 13, 18, 0.78) 52%, rgba(9, 13, 18, 0.62) 100%);
        z-index: 2;
        pointer-events: none;
    }

    .rivas-hero-content {
        position: relative;
        z-index: 3;
    }

    /* Centro de Consulta Digital en Midnight Graphite (#111923) — sin glassmorphism */
    .rivas-consulta-panel {
        background-color: var(--rivas-midnight);
        border: 1px solid var(--rivas-dark-surface);
        border-radius: 10px;
    }

    .rivas-dark-input {
        background-color: var(--rivas-obsidian) !important;
        border: 1px solid var(--rivas-dark-surface) !important;
        color: var(--rivas-white) !important;
    }

    .rivas-dark-input::placeholder {
        color: #64748B !important;
    }

    .rivas-dark-input:focus {
        border-color: var(--rivas-cyan) !important;
        box-shadow: 0 0 0 3px rgba(57, 189, 248, 0.16) !important;
    }

    .hero-slider .carousel-indicators [data-bs-target] {
        width: 24px;
        height: 3px;
        border: 0;
        border-radius: 2px;
        background-color: rgba(255, 255, 255, 0.35);
    }

    .hero-slider .carousel-indicators .active {
        background-color: var(--rivas-cyan);
    }

    /* Fotografía editorial asimétrica */
    .rivas-photo-frame {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--rivas-border);
        background-color: var(--rivas-obsidian);
    }

    .rivas-photo-frame-dark {
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--rivas-dark-surface);
        background-color: var(--rivas-midnight);
    }

    .rivas-editorial-row {
        padding: 1.5rem 0;
        border-bottom: 1px solid var(--rivas-border);
    }

    .rivas-editorial-row:first-child {
        padding-top: 0;
    }

    .rivas-editorial-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    @media (max-width: 991.98px) {
        .rivas-hero {
            min-height: 580px;
        }
    }
</style>
@endpush

@section('content')
<!-- =========================================================
     HERO CINEMATOGRÁFICO + CENTRO DE CONSULTA DIGITAL
     ========================================================= -->
<section class="rivas-hero py-5">
    <div id="heroTrabajosCarousel" class="carousel slide carousel-fade hero-slider" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators mb-3" style="z-index: 4;">
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Foto 1"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="1" aria-label="Foto 2"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="2" aria-label="Foto 3"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="3" aria-label="Foto 4"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="4" aria-label="Foto 5"></button>
        </div>

        <div class="carousel-inner h-100">
            <div class="carousel-item active">
                <img src="/img/trabajos/hero-1-fibra-optica.webp" alt="Medición de potencia óptica y fusión de fibra - Rivas Comunicaciones">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/hero-2-torre-telecomunicaciones.webp" alt="Torre de telecomunicaciones con técnico trabajando en altura">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/hero-3-cobertura-comunidades.webp" alt="Vista panorámica de la zona de cobertura en la comunidad">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/hero-4-caja-nap-fibra.webp" alt="Caja NAP de distribución de fibra óptica">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/hero-5-antena-enlace.webp" alt="Antena de enlace inalámbrico instalada en azotea">
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide="prev" style="z-index: 4; width: 4%;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide="next" style="z-index: 4; width: 4%;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <div class="rivas-hero-scrim"></div>

    <div class="container py-4 py-lg-5 rivas-hero-content">
        <div class="row align-items-center g-5">
            <!-- Columna Editorial Principal -->
            <div class="col-lg-7">
                <div class="d-inline-flex align-items-center gap-2 mb-3">
                    <span class="status-dot"></span>
                    <span class="rivas-kicker-dark">Pinotepa Nacional · San Juan Colorado · Costa Chica</span>
                </div>

                <h1 class="rivas-h1 text-white mb-4">
                    Internet de fibra óptica para tu hogar y negocio.
                </h1>

                <p class="mb-4" style="color: #CBD5E1; max-width: 560px; font-size: 1.0625rem; line-height: 1.7;">
                    Conexión estable y continua en Pinotepa Nacional, Collantes, San Juan Colorado y localidades vecinas. Paquetes desde $300 al mes sin plazos forzosos.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-5">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary btn-lg">
                        Agendar Instalación <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#planes" class="btn btn-brand-outline-light btn-lg">
                        Ver Planes y Tarifas
                    </a>
                </div>

                <!-- Métricas Clave -->
                <div class="row g-4 pt-4" style="border-top: 1px solid var(--rivas-dark-surface); max-width: 560px;">
                    <div class="col-4">
                        <div class="text-white fw-bold fs-4">Desde $300</div>
                        <div class="rivas-text-secondary" style="color: #94A3B8;">Tarifa mensual</div>
                    </div>
                    <div class="col-4">
                        <div class="text-white fw-bold fs-4">24–48 h</div>
                        <div class="rivas-text-secondary" style="color: #94A3B8;">Instalación técnica</div>
                    </div>
                    <div class="col-4">
                        <div class="text-white fw-bold fs-4">0 Meses</div>
                        <div class="rivas-text-secondary" style="color: #94A3B8;">Sin plazo forzoso</div>
                    </div>
                </div>
            </div>

            <!-- Centro de Consulta Digital (100% funcional, integrado en Midnight Graphite) -->
            <div class="col-lg-5">
                <div class="rivas-consulta-panel p-4">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3" style="border-bottom: 1px solid var(--rivas-dark-surface);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-search" style="color: var(--rivas-cyan);"></i>
                            <h5 class="fw-semibold text-white mb-0 fs-6">Centro de Consulta Digital</h5>
                        </div>
                        <span class="status-dot" title="Servicio activo"></span>
                    </div>

                    <div class="mb-4">
                        <label for="heroFolio" class="form-label text-white mb-1">
                            ¿Ya tienes una solicitud o ticket en curso?
                        </label>
                        <p class="rivas-text-secondary mb-3" style="color: #94A3B8;">
                            Ingresa tu folio asignado (<span class="text-white font-monospace">RES-</span> o <span class="text-white font-monospace">TKT-</span>):
                        </p>
                        <form onsubmit="event.preventDefault(); const f = document.getElementById('heroFolio').value.trim(); if(f.startsWith('RES-')) { window.location.href='/reservaciones/'+f; } else if(f.startsWith('TKT-')) { window.location.href='/soporte/ticket/'+f; } else if(f) { window.location.href='/reservaciones/'+f; }">
                            <div class="input-group">
                                <input type="text" class="form-control rivas-dark-input" id="heroFolio" placeholder="Ej. RES-20261011-XXXX" required>
                                <button type="submit" class="btn btn-brand-primary px-3">
                                    Consultar
                                </button>
                            </div>
                        </form>
                    </div>

                    <div class="pt-3" style="border-top: 1px solid var(--rivas-dark-surface);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-white fw-semibold" style="font-size: 0.875rem;">Comunidades con red activa</span>
                            <a href="{{ route('cobertura') }}" class="text-decoration-none fw-medium" style="color: var(--rivas-cyan); font-size: 0.875rem;">
                                Ver cobertura <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <p class="rivas-text-secondary mb-0" style="color: #94A3B8; line-height: 1.6;">
                            La Cruz · El Carrizo · Piedra Blanca · El Chivo · Pocitos · Collantes · La Boquilla · Morelos · San Juan Colorado
                        </p>
                    </div>

                    <div class="mt-3 pt-3" style="border-top: 1px solid var(--rivas-dark-surface);">
                        <a href="https://wa.me/529541234567?text=Hola,%20quisiera%20saber%20si%20tienen%20cobertura%20en%20mi%20comunidad."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-decoration-none d-inline-flex align-items-center gap-2" style="color: #CBD5E1; font-size: 0.875rem;">
                            <i class="bi bi-whatsapp" style="color: var(--rivas-green);"></i>
                            ¿Dudas sobre tu comunidad? Pregunta por WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     SERVICIOS E INFRAESTRUCTURA — DISEÑO EDITORIAL ASIMÉTRICO
     (Sin cuatro tarjetas idénticas)
     ========================================================= -->
<section class="py-5 bg-white" style="border-bottom: 1px solid var(--rivas-border);">
    <div class="container py-5">
        <div class="row mb-5">
            <div class="col-lg-8">
                <span class="rivas-kicker mb-2">Infraestructura de Telecomunicaciones</span>
                <h2 class="rivas-h2 mb-3">Fibra óptica dedicada instalada y operada en la región.</h2>
                <p class="text-slate mb-0" style="max-width: 620px;">
                    Diseñamos, tendemos y mantenemos nuestra propia red de fibra óptica hasta tu domicilio para ofrecer estabilidad constante en hogares y negocios.
                </p>
            </div>
        </div>

        <!-- Bloque Asimétrico 1: Foto grande izquierda + Editorial derecha -->
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-7">
                <div class="rivas-photo-frame">
                    <img src="/img/trabajos/servicio-velocidad-simetrica.jpeg" alt="Velocidad 1:1 simétrica y estabilidad ante el clima" class="w-100 object-fit-cover" style="height: 400px;">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="rivas-editorial-row">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-arrow-down-up text-primary fs-5"></i>
                        <h3 class="rivas-h3 mb-0">Velocidad 1:1 Simétrica</h3>
                    </div>
                    <p class="rivas-text-secondary mb-0">
                        Descarga y sube archivos a la misma velocidad. Videollamadas, clases en línea, respaldos en la nube y transmisiones fluidas incluso con varios dispositivos conectados.
                    </p>
                </div>

                <div class="rivas-editorial-row">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-cloud-lightning text-primary fs-5"></i>
                        <h3 class="rivas-h3 mb-0">Estabilidad ante el Clima</h3>
                    </div>
                    <p class="rivas-text-secondary mb-0">
                        La fibra óptica transmite pulsos de luz, no electricidad. Reduce drásticamente interferencias electromagnéticas y cortes durante tormentas en la costa.
                    </p>
                </div>
            </div>
        </div>

        <!-- Bloque Asimétrico 2: Editorial izquierda + Foto de infraestructura derecha -->
        <div class="row align-items-center g-5">
            <div class="col-lg-5 order-2 order-lg-1">
                <div class="rivas-editorial-row">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-router text-primary fs-5"></i>
                        <h3 class="rivas-h3 mb-0">WiFi Doble Banda Gigabit</h3>
                    </div>
                    <p class="rivas-text-secondary mb-0">
                        Módem de doble banda (2.4 y 5 GHz) incluido en tu servicio. Nuestro técnico lo deja instalado, configurado y probado directamente en tu domicilio.
                    </p>
                </div>

                <div class="rivas-editorial-row">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-headset text-primary fs-5"></i>
                        <h3 class="rivas-h3 mb-0">Soporte Técnico Local</h3>
                    </div>
                    <p class="rivas-text-secondary mb-0">
                        Cuadrillas presenciales en la región y atención directa vía WhatsApp o portal de tickets, sin esperas en conmutadores automatizados.
                    </p>
                </div>
            </div>
            <div class="col-lg-7 order-1 order-lg-2">
                <div class="rivas-photo-frame">
                    <img src="/img/trabajos/servicio-wifi-doble-banda-gigabit.png" alt="WiFi Doble Banda Gigabit y soporte técnico local Rivas" class="w-100 object-fit-cover" style="height: 380px;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     PLANES DE INTERNET — FONDO CLARO, PRECIOS GRANDES
     ========================================================= -->
<section id="planes" class="py-5" style="background-color: var(--rivas-arctic);">
    <div class="container py-5">
        <div class="row align-items-end mb-5 g-3">
            <div class="col-lg-7">
                <span class="rivas-kicker mb-2">Tarifas Transparentes</span>
                <h2 class="rivas-h2 mb-2">Planes diseñados para cada necesidad</h2>
                <p class="text-slate mb-0">
                    Precios finales en Pesos Mexicanos (MXN) con IVA incluido. Sin contratos forzosos.
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="{{ route('planes.index') }}" class="btn btn-outline-primary">
                    Ver tabla comparativa completa <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4 justify-content-center align-items-stretch">
            @forelse ($planesDestacados as $plan)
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
                            {{ $plan->descripcion ?: 'Conexión simétrica dedicada de fibra óptica de alta velocidad.' }}
                        </p>

                        <!-- Precio Grande y Claro -->
                        <div class="py-3 mb-4" style="border-top: 1px solid var(--rivas-border); border-bottom: 1px solid var(--rivas-border);">
                            <div class="d-flex align-items-baseline gap-1">
                                <span class="fs-4 fw-bold text-dark">$</span>
                                <span class="fw-bold text-dark" style="font-size: 2.75rem; line-height: 1; font-variant-numeric: tabular-nums;">{{ number_format($plan->precio_mensual, 2) }}</span>
                                <span class="rivas-text-secondary">/ mes</span>
                            </div>
                            <span class="rivas-text-secondary d-block mt-1">MXN · IVA incluido · Sin plazo forzoso</span>
                        </div>

                        <!-- Características -->
                        <ul class="list-unstyled rivas-text-secondary mb-4 d-flex flex-column gap-2 flex-grow-1">
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-primary fs-5"></i>
                                <span><strong class="text-dark">{{ $plan->velocidad_descarga }} Mbps</strong> de descarga garantizada</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-primary fs-5"></i>
                                <span><strong class="text-dark">{{ $plan->velocidad_carga }} Mbps</strong> de subida simétrica real</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-primary fs-5"></i>
                                <span>Módem WiFi Doble Banda (2.4 y 5.0 GHz)</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-primary fs-5"></i>
                                <span>Datos ilimitados sin reducción de velocidad</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check2 text-primary fs-5"></i>
                                <span>Soporte técnico preferente en tu comunidad</span>
                            </li>
                        </ul>

                        <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}" class="btn {{ $isFeatured ? 'btn-brand-primary' : 'btn-outline-primary' }} w-100 mt-auto">
                            Solicitar Este Plan <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="rivas-surface p-5">
                        <i class="bi bi-broadcast text-slate display-4"></i>
                        <h3 class="rivas-h3 mt-3">Actualizando catálogo de planes</h3>
                        <p class="rivas-text-secondary mb-0">Por favor consulta nuevamente en unos momentos o contáctanos directamente.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- =========================================================
     PROMOCIONES VIGENTES (SOBRIO, SIN EXCESO DE COLORES)
     ========================================================= -->
@if ($promociones->isNotEmpty())
<section class="py-5 bg-white" style="border-top: 1px solid var(--rivas-border);">
    <div class="container py-4">
        <div class="row align-items-end mb-5 g-3">
            <div class="col-lg-8">
                <span class="rivas-kicker mb-2">Promociones Vigentes</span>
                <h2 class="rivas-h2 mb-0">Beneficios activos por tiempo limitado</h2>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('promociones.index') }}" class="btn btn-outline-primary btn-sm">
                    Ver todas las promociones <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($promociones as $promo)
                <div class="col-md-4">
                    <div class="rivas-surface h-100 overflow-hidden d-flex flex-column">
                        <div class="p-3 d-flex justify-content-between align-items-center" style="background-color: var(--rivas-midnight); border-bottom: 1px solid var(--rivas-dark-surface);">
                            <h5 class="fw-semibold mb-0 text-white fs-6">{{ $promo->titulo }}</h5>
                            <span class="font-monospace" style="font-size: 0.78rem; color: var(--rivas-green);">{{ $promo->fecha_vencimiento->format('d/m/Y') }}</span>
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <p class="rivas-text-secondary mb-3">{{ $promo->descripcion }}</p>
                            @if ($promo->planes->isNotEmpty())
                                <div class="mb-4 rivas-text-secondary">
                                    <strong class="text-dark d-block mb-1">Aplica en:</strong>
                                    @foreach ($promo->planes as $p)
                                        <span class="me-2">• {{ $p->nombre }}</span>
                                    @endforeach
                                </div>
                            @endif
                            <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary w-100 mt-auto">
                                Aprovechar Promoción
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- =========================================================
     COBERTURA Y DESPLIEGUES REALES — SECCIÓN OSCURA (#090D12)
     ========================================================= -->
<section class="py-5" style="background-color: var(--rivas-obsidian); border-top: 1px solid var(--rivas-dark-surface);">
    <div class="container py-5">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7">
                <span class="rivas-kicker-dark mb-2">Cobertura y Operación en Campo</span>
                <h2 class="rivas-h2 text-white mb-2">Presencia real en Pinotepa Nacional y comunidades de la región.</h2>
                <p class="mb-0" style="color: #94A3B8; max-width: 600px;">
                    Fotografías reales de nuestras cuadrillas, empalmes por fusión e infraestructura instalada en la Costa Chica.
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="{{ route('cobertura') }}" class="btn btn-brand-outline-light">
                    Consultar Cobertura Completa <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Mosaico Asimétrico de Fotografías Reales -->
        <div class="row g-3 mb-5">
            <div class="col-lg-7">
                <div class="rivas-photo-frame-dark position-relative" style="height: 360px;">
                    <img src="/img/trabajos/galeria-1-fusion-fibra.webp" alt="Medición de potencia óptica y empalme de fibra" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background-color: rgba(9, 13, 18, 0.78);">
                        <span class="small fw-medium">Medición óptica y fusión de fibra</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 d-flex flex-column gap-3">
                <div class="rivas-photo-frame-dark position-relative" style="height: 172px;">
                    <img src="/img/trabajos/galeria-2-cobertura-regional.webp" alt="Vista panorámica de cobertura en la comunidad" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background-color: rgba(9, 13, 18, 0.78);">
                        <span class="small fw-medium">Cobertura regional en comunidades</span>
                    </div>
                </div>
                <div class="rivas-photo-frame-dark position-relative" style="height: 172px;">
                    <img src="/img/trabajos/galeria-3-enlaces-antenas.webp" alt="Antena de enlace instalada en azotea" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white" style="background-color: rgba(9, 13, 18, 0.78);">
                        <span class="small fw-medium">Enlaces y antenas en operación</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Localidades Activas -->
        <div class="rivas-dark-panel p-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="status-dot"></span>
                        <span class="text-white fw-semibold" style="font-size: 0.9375rem;">Localidades con servicio activo</span>
                    </div>
                    <p class="rivas-text-secondary mb-0" style="color: #94A3B8;">
                        La Cruz Pinotepa Nacional · El Carrizo · Piedra Blanca · Cerro de la Esperanza (El Chivo) · Pocitos · Collantes · La Boquilla · Morelos · San Juan Colorado
                    </p>
                </div>
                <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary">
                        Solicitar Instalación
                    </a>
                    <a href="https://wa.me/529541234567?text=Hola,%20quisiera%20asesor%C3%ADa%20para%20contratar%20internet."
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-brand-outline-light">
                        <i class="bi bi-whatsapp" style="color: var(--rivas-green);"></i> WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var el = document.getElementById('heroTrabajosCarousel');
        if (el && typeof bootstrap !== 'undefined' && bootstrap.Carousel) {
            var c = bootstrap.Carousel.getOrCreateInstance(el, {
                interval: 5000,
                ride: 'carousel',
                wrap: true,
                pause: false
            });
            c.cycle();
        }
    });
</script>
@endpush
@endsection
