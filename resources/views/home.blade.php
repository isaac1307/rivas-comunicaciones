@extends('layouts.app')

@section('title', 'Internet de Fibra Óptica Simétrica - Rivas Comunicaciones')

@push('styles')
<style>
    .hero-section {
        position: relative;
        min-height: 600px;
        overflow: hidden;
        background-color: #0a1128;
    }
    .hero-slider,
    .hero-slider .carousel-inner,
    .hero-slider .carousel-item {
        position: absolute !important;
        top: 0;
        left: 0;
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
    .hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(10, 17, 40, 0.65) 0%, rgba(10, 17, 40, 0.55) 50%, rgba(7, 12, 29, 0.78) 100%);
        z-index: 2;
        pointer-events: none;
    }
    .hero-content {
        position: relative;
        z-index: 3;
    }
    .hero-glass-card {
        background-color: rgba(16, 25, 53, 0.85) !important;
        backdrop-filter: blur(14px) !important;
        -webkit-backdrop-filter: blur(14px) !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
    }
</style>
@endpush

@section('content')
<!-- Hero Section con Slider de Trabajos Reales -->
<section class="position-relative overflow-hidden hero-section d-flex align-items-center py-5 py-lg-6">
    <!-- Background Slider Automático -->
    <div id="heroTrabajosCarousel" class="carousel slide carousel-fade position-absolute top-0 start-0 w-100 h-100 hero-slider" data-bs-ride="carousel" data-bs-interval="3500">
        <!-- Indicadores -->
        <div class="carousel-indicators mb-3" style="z-index: 4;">
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Foto 1"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="1" aria-label="Foto 2"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="2" aria-label="Foto 3"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="3" aria-label="Foto 4"></button>
            <button type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide-to="4" aria-label="Foto 5"></button>
        </div>

        <div class="carousel-inner h-100">
            <div class="carousel-item active">
                <img src="/img/trabajos/1.webp" alt="Despliegue de fibra óptica en la región - Rivas Comunicaciones">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/2.webp" alt="Instalaciones técnicas en campo">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/3.webp" alt="Empalmes y tendido de cable de fibra óptica">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/4.webp" alt="Infraestructura y equipos de telecomunicaciones">
            </div>
            <div class="carousel-item">
                <img src="/img/trabajos/5.webp" alt="Atención e instalación a clientes en la comunidad">
            </div>
        </div>

        <!-- Controles Prev / Next -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide="prev" style="z-index: 4; width: 4%;">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroTrabajosCarousel" data-bs-slide="next" style="z-index: 4; width: 4%;">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <!-- Overlay Nítido para Legibilidad Impecable -->
    <div class="hero-overlay"></div>

    <!-- Contenido del Hero en Primer Plano -->
    <div class="container py-4 py-lg-5 position-relative hero-content" style="z-index: 3;">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 text-center text-lg-start">
                <!-- Badge de Estado Local -->
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1_5 rounded-pill mb-3" style="background-color: rgba(255,255,255,0.12); border: 1px solid rgba(255,255,255,0.22); backdrop-filter: blur(8px);">
                    <span class="status-dot"></span>
                    <span class="text-white small fw-semibold" style="font-size: 0.8125rem;">Cobertura Activa • Pinotepa Nacional, San Juan Colorado y Comunidades</span>
                </div>

                <h1 class="display-4 fw-extrabold text-white mb-3" style="line-height: 1.15; letter-spacing: -0.03em; text-shadow: 0 2px 10px rgba(0,0,0,0.6);">
                    Internet de alta velocidad para tu hogar y negocio.
                </h1>

                <p class="lead mb-4 text-white" style="font-size: 1.15rem; max-width: 580px; line-height: 1.75; text-shadow: 0 2px 8px rgba(0,0,0,0.7); opacity: 0.95;">
                    Conexión estable y continua en Pinotepa Nacional, Collantes, San Juan Colorado y localidades vecinas. Paquetes desde $300 al mes sin plazos forzosos.
                </p>

                <!-- Botones de Acción -->
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start mb-4">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary btn-lg px-4 py-2_5 shadow-lg">
                        <i class="bi bi-calendar-check me-2"></i> Agendar Instalación
                    </a>
                    <a href="#planes" class="btn btn-brand-outline-light btn-lg px-4 py-2_5" style="backdrop-filter: blur(8px); background-color: rgba(255,255,255,0.1);">
                        <i class="bi bi-arrow-down-circle me-2"></i> Ver Planes y Tarifas
                    </a>
                </div>

                <!-- Métricas Clave de Servicio -->
                <div class="row g-3 pt-3 text-start justify-content-center justify-content-lg-start" style="border-top: 1px solid rgba(255,255,255,0.15); max-width: 580px;">
                    <div class="col-4">
                        <div class="text-white fw-extrabold fs-4 mb-0" style="font-variant-numeric: tabular-nums; text-shadow: 0 1px 4px rgba(0,0,0,0.5);">Desde $300</div>
                        <div class="text-light opacity-80 small" style="font-size: 0.775rem;">Tarifa mensual clara</div>
                    </div>
                    <div class="col-4">
                        <div class="text-white fw-extrabold fs-4 mb-0" style="font-variant-numeric: tabular-nums; text-shadow: 0 1px 4px rgba(0,0,0,0.5);">24-48h</div>
                        <div class="text-light opacity-80 small" style="font-size: 0.775rem;">Instalación técnica ágil</div>
                    </div>
                    <div class="col-4">
                        <div class="text-white fw-extrabold fs-4 mb-0" style="font-variant-numeric: tabular-nums; text-shadow: 0 1px 4px rgba(0,0,0,0.5);">0 Meses</div>
                        <div class="text-light opacity-80 small" style="font-size: 0.775rem;">Sin plazos forzosos</div>
                    </div>
                </div>

                <!-- Badge fotos reales -->
                <div class="mt-3">
                    <span class="d-inline-flex align-items-center gap-2 text-white small px-3 py-1 rounded-pill" style="background-color: rgba(0,0,0,0.35); backdrop-filter: blur(6px); font-size: 0.75rem;">
                        <i class="bi bi-camera-fill text-info"></i> Fotografías reales de nuestras cuadrillas e infraestructura en la región
                    </span>
                </div>
            </div>

            <!-- Columna Derecha: Tarjeta de Autoservicio y Zonas Glassmorphism -->
            <div class="col-lg-5">
                <div class="p-4 rounded-4 shadow-lg hero-glass-card">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3" style="border-bottom: 1px solid rgba(255,255,255,0.1);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-search text-primary fs-5"></i>
                            <h5 class="fw-bold text-white mb-0 fs-6">Centro de Consulta Digital</h5>
                        </div>
                        <span class="badge rounded-pill bg-primary bg-opacity-25 text-info border border-info border-opacity-25 small" style="font-size: 0.7rem;">Autoservicio</span>
                    </div>

                    <!-- Buscador de Folio -->
                    <div class="mb-4">
                        <label for="heroFolio" class="form-label text-light small fw-medium mb-1">
                            ¿Ya tienes una solicitud o ticket en curso?
                        </label>
                        <p class="text-secondary small mb-2" style="font-size: 0.8rem; color: #cbd5e1 !important;">
                            Ingresa tu folio asignado (<span class="text-white font-monospace">RES-</span> o <span class="text-white font-monospace">TKT-</span>):
                        </p>
                        <form onsubmit="event.preventDefault(); const f = document.getElementById('heroFolio').value.trim(); if(f.startsWith('RES-')) { window.location.href='/reservaciones/'+f; } else if(f.startsWith('TKT-')) { window.location.href='/soporte/ticket/'+f; } else if(f) { window.location.href='/reservaciones/'+f; }">
                            <div class="input-group">
                                <span class="input-group-text border-0 text-secondary" style="background-color: rgba(255,255,255,0.1);">
                                    <i class="bi bi-upc-scan text-white-50"></i>
                                </span>
                                <input type="text" class="form-control text-white border-0" id="heroFolio" placeholder="Ej. RES-20261011-XXXX" required style="background-color: rgba(255,255,255,0.1); font-size: 0.875rem;">
                                <button type="submit" class="btn btn-brand-primary px-3 fw-semibold" style="font-size: 0.875rem;">
                                    Consultar
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Factibilidad de Zonas Reales -->
                    <div class="pt-3" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-white small fw-semibold">Comunidades con red activa:</span>
                            <a href="{{ route('cobertura') }}" class="text-info small text-decoration-none">Ver mapa <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <div class="d-flex flex-wrap gap-1_5" style="gap: 6px;">
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> La Cruz
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> El Carrizo
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> Piedra Blanca
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> El Chivo
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> Pocitos
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> Collantes
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> La Boquilla
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> Morelos
                            </span>
                            <span class="badge py-1 px-2 text-white" style="background-color: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15); font-weight: 500; font-size: 0.75rem;">
                                <i class="bi bi-check2 text-success me-1"></i> San Juan Colorado
                            </span>
                        </div>
                    </div>

                    <!-- Enlace a Asesor Humano -->
                    <div class="mt-3 pt-3 text-center" style="border-top: 1px solid rgba(255,255,255,0.1);">
                        <a href="https://wa.me/529541234567?text=Hola,%20quisiera%20saber%20si%20tienen%20cobertura%20en%20mi%20comunidad." 
                           target="_blank" 
                           rel="noopener noreferrer"
                           class="text-decoration-none text-light small d-inline-flex align-items-center gap-1">
                            <i class="bi bi-whatsapp text-success"></i> ¿Dudas sobre tu comunidad? Pregunta en WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Ventajas Reales: Enfoque claro, sin tecnicismos inflados -->
<section class="py-5" style="background-color: var(--rc-bg); border-bottom: 1px solid var(--rc-border);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 0.05em;">Infraestructura de Grado Telecom</span>
            <h2 class="display-6 fw-extrabold text-dark tracking-tight mt-1 mb-2">Por qué la fibra óptica simétrica marca la diferencia</h2>
            <p class="text-secondary mx-auto" style="max-width: 620px; font-size: 1.05rem;">
                No todas las conexiones son iguales. Conoce la ventaja técnica de contar con un enlace de fibra dedicado hasta tu sala.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 h-100 bg-white shadow-sm" style="border: 1px solid rgba(226, 232, 240, 0.85); transition: transform 200ms ease, box-shadow 200ms ease;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-3 mb-3" style="background-color: #eff6ff; color: #1d4ed8; font-size: 1.4rem;">
                        <i class="bi bi-arrow-down-up"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Velocidad 1:1 Simétrica</h5>
                    <p class="text-secondary small mb-0" style="line-height: 1.65;">
                        Descarga y sube archivos exactamente a la misma velocidad. Tus transmisiones en vivo y videollamadas nunca más se congelarán mientras otros navegan.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 h-100 bg-white shadow-sm" style="border: 1px solid rgba(226, 232, 240, 0.85); transition: transform 200ms ease, box-shadow 200ms ease;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-3 mb-3" style="background-color: #ecfdf5; color: #059669; font-size: 1.4rem;">
                        <i class="bi bi-cloud-lightning"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Inmune al Clima</h5>
                    <p class="text-secondary small mb-0" style="line-height: 1.65;">
                        La fibra óptica transmite pulsos de luz, no electricidad. No sufre de interferencias electromagnéticas ni caídas de señal durante tormentas o lluvias en la costa.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 h-100 bg-white shadow-sm" style="border: 1px solid rgba(226, 232, 240, 0.85); transition: transform 200ms ease, box-shadow 200ms ease;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-3 mb-3" style="background-color: #f8fafc; color: #0f172a; font-size: 1.4rem; border: 1px solid #e2e8f0;">
                        <i class="bi bi-router"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">WiFi Doble Banda Gigabit</h5>
                    <p class="text-secondary small mb-0" style="line-height: 1.65;">
                        Equipo de última generación (2.4 & 5 GHz) incluido en tu contrato. El técnico lo deja perfectamente configurado y optimizado en tu domicilio.
                    </p>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="p-4 rounded-4 h-100 bg-white shadow-sm" style="border: 1px solid rgba(226, 232, 240, 0.85); transition: transform 200ms ease, box-shadow 200ms ease;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-3 mb-3" style="background-color: #fef3c7; color: #d97706; font-size: 1.4rem;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <h5 class="fw-bold text-dark mb-2">Soporte Técnico Cercano</h5>
                    <p class="text-secondary small mb-0" style="line-height: 1.65;">
                        Equipo humano local que atiende reportes de inmediato vía WhatsApp y cuadrillas técnicas presenciales. Sin esperas interminables de conmutador.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Catálogo de Planes Destacados -->
<section id="planes" class="py-5" style="background-color: var(--rc-bg-soft);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 0.05em;">Tarifas Transparentes</span>
            <h2 class="display-6 fw-extrabold text-dark tracking-tight mt-1 mb-2">Planes diseñados para cada necesidad</h2>
            <p class="text-secondary mx-auto" style="max-width: 620px; font-size: 1.05rem;">
                Precios claros en Pesos Mexicanos (MXN) con IVA incluido. Sin sorpresas al final del mes ni contratos forzosos.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse ($planesDestacados as $plan)
                <div class="col-lg-4 col-md-6">
                    <div class="card card-plan h-100 p-4 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge-speed">
                                <i class="bi bi-speedometer2 me-1"></i> {{ $plan->velocidad_descarga }} Mbps Simétricos
                            </span>
                            <span class="badge bg-light text-secondary border small">Fibra FTTH</span>
                        </div>

                        <h3 class="fw-extrabold text-dark mb-1 fs-4">{{ $plan->nombre }}</h3>
                        <p class="text-muted small mb-3" style="min-height: 42px;">{{ $plan->descripcion ?: 'Conexión simétrica dedicada de fibra óptica de alta velocidad.' }}</p>
                        
                        <!-- Precio Mensual -->
                        <div class="py-3 px-3 mb-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px solid var(--rc-border);">
                            <div class="d-flex justify-content-center align-items-baseline">
                                <span class="fs-5 fw-bold text-dark me-1">$</span>
                                <span class="display-6 fw-extrabold text-dark" style="font-variant-numeric: tabular-nums;">{{ number_format($plan->precio_mensual, 2) }}</span>
                                <span class="text-muted small ms-1">/ mes</span>
                            </div>
                            <span class="text-muted small d-block mt-1" style="font-size: 0.775rem;">IVA incluido • Sin plazo forzoso</span>
                        </div>

                        <!-- Lista de Características -->
                        <ul class="list-unstyled small text-secondary mb-4 d-flex flex-column gap-2 flex-grow-1" style="font-size: 0.9rem;">
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <span><strong>{{ $plan->velocidad_descarga }} Mbps</strong> de descarga garantizada</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <span><strong>{{ $plan->velocidad_carga }} Mbps</strong> de subida simétrica real</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <span>Módem WiFi Doble Banda (2.4 & 5.0 GHz)</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <span>Datos ilimitados sin reducción de velocidad</span>
                            </li>
                            <li class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-primary"></i>
                                <span>Soporte técnico preferente en tu comunidad</span>
                            </li>
                        </ul>

                        <!-- Botón de Contratación -->
                        <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}" class="btn btn-brand-primary w-100 py-2_5 fw-semibold mt-auto">
                            Solicitar Este Plan <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-white rounded-4 border">
                        <i class="bi bi-broadcast text-muted display-4"></i>
                        <h5 class="mt-3 text-dark fw-bold">Actualizando catálogo de planes</h5>
                        <p class="text-muted small">Por favor consulta nuevamente en unos momentos o contáctanos directamente.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('planes.index') }}" class="btn btn-outline-primary px-4 py-2 fw-semibold" style="border-radius: 0.625rem;">
                Ver tabla comparativa completa <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

<!-- Promociones Vigentes (Condicional) -->
@if ($promociones->isNotEmpty())
<section class="py-5" style="background-color: var(--rc-bg); border-top: 1px solid var(--rc-border); border-bottom: 1px solid var(--rc-border);">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge rounded-pill bg-danger-subtle text-danger px-3 py-1_5 fw-bold text-uppercase small">Beneficios Especiales</span>
            <h2 class="display-6 fw-extrabold text-dark tracking-tight mt-2 mb-2">Promociones Activas por Tiempo Limitado</h2>
            <p class="text-secondary mx-auto" style="max-width: 600px; font-size: 1.05rem;">Aprovecha descuentos en instalación y mensualidades para nuevas contrataciones.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach ($promociones as $promo)
                <div class="col-md-4">
                    <div class="card h-100 rounded-4 overflow-hidden bg-white shadow-sm" style="border: 1px solid var(--rc-border);">
                        <div class="p-3 text-white" style="background-color: var(--rc-dark);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-danger small">Promoción Especial</span>
                                <small class="text-secondary font-monospace">Vence: {{ $promo->fecha_vencimiento->format('d/m/Y') }}</small>
                            </div>
                            <h5 class="fw-bold mb-0 mt-2 text-white">{{ $promo->titulo }}</h5>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <p class="text-secondary small mb-3" style="line-height: 1.6;">{{ $promo->descripcion }}</p>
                            
                            @if ($promo->planes->isNotEmpty())
                                <div class="mb-4">
                                    <span class="small fw-bold text-dark d-block mb-1">Aplica en los siguientes planes:</span>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach ($promo->planes as $p)
                                            <span class="badge bg-light text-dark border">{{ $p->nombre }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <div class="mt-auto pt-3 border-top">
                                <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary w-100 fw-semibold py-2">
                                    Aprovechar Promoción
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Preguntas Frecuentes Reales: Claridad y honestidad local -->
<section class="py-5" style="background-color: var(--rc-bg);">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="text-center mb-5">
                    <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 0.05em;">Respuestas Claras</span>
                    <h2 class="display-6 fw-extrabold text-dark tracking-tight mt-1 mb-2">Preguntas frecuentes antes de contratar</h2>
                    <p class="text-secondary" style="font-size: 1.05rem;">Todo lo que necesitas saber sobre el servicio, instalación y cobertura.</p>
                </div>

                <div class="accordion accordion-flush rounded-4 overflow-hidden shadow-sm" id="faqAccordion" style="border: 1px solid var(--rc-border); background-color: #ffffff;">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeading1">
                            <button class="accordion-button fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                ¿Qué significa que el internet sea 100% simétrico?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" aria-labelledby="faqHeading1" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary small" style="line-height: 1.7; font-size: 0.95rem;">
                                La mayoría de las empresas tradicionales te dan mucha velocidad de descarga pero muy poca de subida (ej. 50 Megas de descarga y solo 5 de subida). Con <strong>Rivas Comunicaciones</strong>, si contratas 100 Megas, recibes 100 Megas para descargar y 100 Megas para subir. Esto es fundamental para trabajar en videollamadas fluidas, jugar online sin lag y respaldar fotos o videos rápidamente.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeading2">
                            <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                ¿Cuánto tiempo tarda la instalación una vez agendada?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" aria-labelledby="faqHeading2" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary small" style="line-height: 1.7; font-size: 0.95rem;">
                                Una vez que llenas el formulario de reservación o nos contactas, nuestro equipo técnico valida la factibilidad en tu domicilio y coordinamos la cita. El tiempo promedio de instalación es de <strong>24 a 48 horas hábiles</strong> en zonas con red activa.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeading3">
                            <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                ¿Hay plazos forzosos o penalizaciones por cancelación?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" aria-labelledby="faqHeading3" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary small" style="line-height: 1.7; font-size: 0.95rem;">
                                No. Creemos en ganar tu preferencia con un servicio confiable día a día. Nuestros contratos residenciales no te amarran a plazos forzosos de 12 o 24 meses. Si en algún momento decides pausar o cancelar el servicio, solo solicitas la recolección del equipo módem.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="faqHeading4">
                            <button class="accordion-button collapsed fw-bold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                ¿Cómo puedo pagar mi mensualidad?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" aria-labelledby="faqHeading4" data-bs-parent="#faqAccordion">
                            <div class="accordion-body text-secondary small" style="line-height: 1.7; font-size: 0.95rem;">
                                Ofrecemos múltiples formas de pago cómodas: transferencia bancaria (SPEI), pago en tiendas de conveniencia locales (OXXO) y atención directa en nuestra oficina y puntos autorizados.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Franja de Métricas y Desempeño Técnico con Color -->
<section class="py-5" style="background-color: var(--rc-bg); border-top: 1px solid var(--rc-border); border-bottom: 1px solid var(--rc-border);">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-lg-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100 text-center" style="border: 1px solid rgba(226, 232, 240, 0.85); border-top: 4px solid #10b981;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle mb-2" style="background-color: #ecfdf5; color: #10b981; font-size: 1.3rem;">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <div class="display-6 fw-extrabold text-dark mb-0" style="font-variant-numeric: tabular-nums;">&lt; 12 ms</div>
                    <span class="text-secondary small fw-semibold">Latencia Promedio Local</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100 text-center" style="border: 1px solid rgba(226, 232, 240, 0.85); border-top: 4px solid #2563eb;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle mb-2" style="background-color: #eff6ff; color: #2563eb; font-size: 1.3rem;">
                        <i class="bi bi-shield-check"></i>
                    </div>
                    <div class="display-6 fw-extrabold text-dark mb-0" style="font-variant-numeric: tabular-nums;">99.8%</div>
                    <span class="text-secondary small fw-semibold">Disponibilidad de Red</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100 text-center" style="border: 1px solid rgba(226, 232, 240, 0.85); border-top: 4px solid #7c3aed;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle mb-2" style="background-color: #f5f3ff; color: #7c3aed; font-size: 1.3rem;">
                        <i class="bi bi-arrow-down-up"></i>
                    </div>
                    <div class="display-6 fw-extrabold text-dark mb-0" style="font-variant-numeric: tabular-nums;">1:1</div>
                    <span class="text-secondary small fw-semibold">Simetría FTTH Garantizada</span>
                </div>
            </div>

            <div class="col-6 col-lg-3">
                <div class="p-4 rounded-4 bg-white shadow-sm h-100 text-center" style="border: 1px solid rgba(226, 232, 240, 0.85); border-top: 4px solid #f59e0b;">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 rounded-circle mb-2" style="background-color: #fffbeb; color: #f59e0b; font-size: 1.3rem;">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>
                    <div class="display-6 fw-extrabold text-dark mb-0" style="font-variant-numeric: tabular-nums;">24 - 48h</div>
                    <span class="text-secondary small fw-semibold">Instalación en tu comunidad</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonios Reales de Clientes en la Región -->
<section class="py-5" style="background-color: var(--rc-bg-soft);">
    <div class="container py-4">
        <div class="text-center mb-5">
            <span class="badge rounded-pill px-3 py-1_5 fw-bold text-uppercase small" style="background-color: #e0e7ff; color: #4338ca;">Opiniones Reales</span>
            <h2 class="display-6 fw-extrabold text-dark tracking-tight mt-2 mb-2">Lo que dicen las familias y negocios de la región</h2>
            <p class="text-secondary mx-auto" style="max-width: 620px; font-size: 1.05rem;">
                Conoce las experiencias de quienes ya disfrutan de conexión estable en sus comunidades.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Testimonio 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 p-4 rounded-4 bg-white shadow-sm border-0 d-flex flex-column" style="border: 1px solid rgba(226, 232, 240, 0.85) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-warning small">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <span class="badge rounded-pill px-2_5 py-1 small fw-semibold" style="background-color: #eff6ff; color: #1d4ed8; font-size: 0.75rem;">
                            <i class="bi bi-house-door-fill me-1"></i> Hogar & Tareas
                        </span>
                    </div>
                    <p class="text-secondary small mb-4 flex-grow-1" style="font-size: 0.95rem; line-height: 1.7;">
                        "En La Cruz necesitábamos un internet que no se cayera cada vez que llueve o hace viento. Con el plan de 15 Megas mis hijos hacen sus tareas en línea y vemos películas sin que se quede cargando."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm" style="width: 42px; height: 42px; background: linear-gradient(135deg, #3b82f6, #1d4ed8); font-size: 0.95rem;">
                            FS
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 fs-6">Familia Salgado</h6>
                            <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> La Cruz Pinotepa Nacional</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonio 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 p-4 rounded-4 bg-white shadow-sm border-0 d-flex flex-column" style="border: 1px solid rgba(226, 232, 240, 0.85) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-warning small">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <span class="badge rounded-pill px-2_5 py-1 small fw-semibold" style="background-color: #ecfdf5; color: #059669; font-size: 0.75rem;">
                            <i class="bi bi-controller me-1"></i> Conexión Rápida
                        </span>
                    </div>
                    <p class="text-secondary small mb-4 flex-grow-1" style="font-size: 0.95rem; line-height: 1.7;">
                        "Contratamos el plan de 20 Megas aquí en Collantes y la velocidad llega completa. Los videos en YouTube y las videollamadas con familiares fuera del pueblo abren al instante."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm" style="width: 42px; height: 42px; background: linear-gradient(135deg, #10b981, #059669); font-size: 0.95rem;">
                            HR
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 fs-6">Héctor Ramírez</h6>
                            <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Collantes</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Testimonio 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 p-4 rounded-4 bg-white shadow-sm border-0 d-flex flex-column" style="border: 1px solid rgba(226, 232, 240, 0.85) !important;">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="text-warning small">
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                            <i class="bi bi-star-fill"></i>
                        </div>
                        <span class="badge rounded-pill px-2_5 py-1 small fw-semibold" style="background-color: #fffbeb; color: #b45309; font-size: 0.75rem;">
                            <i class="bi bi-shop me-1"></i> Comercio Local
                        </span>
                    </div>
                    <p class="text-secondary small mb-4 flex-grow-1" style="font-size: 0.95rem; line-height: 1.7;">
                        "Para nuestro negocio en San Juan Colorado es indispensable tener internet constante para pagos y comunicación. Excelente servicio técnico y precio justo sin plazos forzosos."
                    </p>
                    <div class="d-flex align-items-center gap-3 pt-3 border-top">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow-sm" style="width: 42px; height: 42px; background: linear-gradient(135deg, #f59e0b, #d97706); font-size: 0.95rem;">
                            MT
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-0 fs-6">Maricela Torres</h6>
                            <small class="text-muted"><i class="bi bi-geo-alt-fill text-danger me-1"></i> San Juan Colorado</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mosaico Visual de Fotos de Trabajos en la Región -->
<section class="py-5" style="background-color: var(--rc-bg); border-top: 1px solid var(--rc-border);">
    <div class="container py-3">
        <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
            <div>
                <span class="text-primary fw-bold text-uppercase small" style="letter-spacing: 0.05em;">Galería de Campo</span>
                <h3 class="fw-extrabold text-dark tracking-tight mt-1 mb-0">Nuestros despliegues técnicos en la región</h3>
            </div>
            <a href="{{ route('nosotros') }}" class="btn btn-sm btn-outline-primary px-3 py-2 fw-semibold">
                Conoce más de nuestro equipo <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-3">
            <div class="col-md-4 col-6">
                <div class="rounded-4 overflow-hidden position-relative shadow-sm" style="height: 220px; border: 1px solid rgba(226, 232, 240, 0.9);">
                    <img src="/img/trabajos/1.webp" alt="Tendido de fibra óptica" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white" style="background: linear-gradient(0deg, rgba(10,17,40,0.85) 0%, transparent 100%); font-size: 0.775rem;">
                        <span class="badge bg-primary text-white me-1">Tendido</span> Infraestructura en postes
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="rounded-4 overflow-hidden position-relative shadow-sm" style="height: 220px; border: 1px solid rgba(226, 232, 240, 0.9);">
                    <img src="/img/trabajos/2.webp" alt="Instalación técnica en poste" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white" style="background: linear-gradient(0deg, rgba(10,17,40,0.85) 0%, transparent 100%); font-size: 0.775rem;">
                        <span class="badge bg-success text-white me-1">Cuadrilla</span> Instalación domiciliaria
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-12">
                <div class="rounded-4 overflow-hidden position-relative shadow-sm" style="height: 220px; border: 1px solid rgba(226, 232, 240, 0.9);">
                    <img src="/img/trabajos/3.webp" alt="Equipo de telecomunicaciones" class="w-100 h-100 object-fit-cover">
                    <div class="position-absolute bottom-0 start-0 end-0 p-2 text-white" style="background: linear-gradient(0deg, rgba(10,17,40,0.85) 0%, transparent 100%); font-size: 0.775rem;">
                        <span class="badge bg-info text-dark me-1">Empalme</span> Fibra óptica por fusión
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Llamado a la Acción Final: Vibrante, Cálido y con Garantías de Confianza -->
<section class="py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0a1128 0%, #0d1e4c 50%, #0a1128 100%); border-top: 1px solid rgba(255,255,255,0.08);">
    <div class="container py-4 text-center position-relative" style="z-index: 2;">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <!-- Badges de Sellos de Calidad -->
                <div class="d-flex flex-wrap justify-content-center gap-3 mb-4">
                    <span class="badge py-2 px-3 rounded-pill text-white fw-semibold" style="background-color: rgba(16, 185, 129, 0.18); border: 1px solid rgba(16, 185, 129, 0.4);">
                        <i class="bi bi-shield-fill-check text-success me-1"></i> Velocidad Garantizada
                    </span>
                    <span class="badge py-2 px-3 rounded-pill text-white fw-semibold" style="background-color: rgba(59, 130, 246, 0.18); border: 1px solid rgba(59, 130, 246, 0.4);">
                        <i class="bi bi-unlock-fill text-info me-1"></i> 0 Plazos Forzosos
                    </span>
                    <span class="badge py-2 px-3 rounded-pill text-white fw-semibold" style="background-color: rgba(245, 158, 11, 0.18); border: 1px solid rgba(245, 158, 11, 0.4);">
                        <i class="bi bi-clock-history text-warning me-1"></i> Instalación en 24-48 hrs
                    </span>
                </div>

                <h2 class="display-5 fw-extrabold text-white tracking-tight mb-3" style="text-shadow: 0 2px 10px rgba(0,0,0,0.5);">
                    Conéctate hoy con internet confiable en tu comunidad
                </h2>
                
                <p class="lead text-light mb-4 mx-auto" style="max-width: 620px; font-size: 1.15rem; line-height: 1.75; opacity: 0.9;">
                    Sin contratos forzosos ni letras chiquitas. Planes accesibles desde $300/mes para Pinotepa Nacional, San Juan Colorado, Collantes y localidades cercanas.
                </p>

                <div class="d-flex flex-wrap gap-3 justify-content-center mb-3">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary btn-lg px-4 py-2_5 shadow-lg">
                        <i class="bi bi-calendar-check me-2"></i> Solicitar Instalación Inmediata
                    </a>
                    <a href="https://wa.me/529541234567?text=Hola,%20quisiera%20asesor%C3%ADa%20para%20contratar%20internet." 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn btn-brand-outline-light btn-lg px-4 py-2_5">
                        <i class="bi bi-whatsapp text-success me-2 fs-5"></i> Hablar con un Asesor
                    </a>
                </div>

                <div class="text-secondary small mt-2">
                    <span class="text-white-50"><i class="bi bi-geo-alt-fill text-danger me-1"></i> Cobertura en La Cruz, El Carrizo, Piedra Blanca, El Chivo, Pocitos, Collantes, La Boquilla, Morelos y San Juan Colorado</span>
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
                interval: 3500,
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
