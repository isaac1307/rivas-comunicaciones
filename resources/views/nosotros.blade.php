@extends('layouts.app')

@section('title', 'Nosotros - Acerca de Rivas Comunicaciones')

@push('styles')
<style>
    .nosotros-stat {
        padding: 1.35rem 1rem;
        text-align: center;
    }

    .nosotros-stat-num {
        font-family: var(--rivas-font-display);
        font-size: 1.95rem;
        font-weight: 800;
        line-height: 1.1;
        color: var(--rivas-navy);
    }

    .valor-card {
        position: relative;
        background-color: var(--rivas-white);
        border: 1px solid #D5DEE9;
        border-radius: 16px;
        padding: 1.85rem;
        height: 100%;
        overflow: hidden;
        transition: transform 260ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 260ms ease;
    }

    .valor-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background-color: var(--rivas-lime);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform 280ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .valor-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px -24px rgba(4, 27, 58, 0.22);
    }

    .valor-card:hover::before {
        transform: scaleX(1);
    }
</style>
@endpush

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Acerca de Rivas</span>
        <h1>Conectando la Costa Chica con red propia y trato cercano.</h1>
        <p>
            Somos un proveedor de internet regional comprometido con llevar fibra óptica estable y atención técnica directa a hogares y negocios.
        </p>
    </div>
    <div class="rivas-page-banner-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 42" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,14 C360,16 960,42 1220,30 C1320,25 1385,10 1440,0 L1440,42 L0,42 Z" fill="#EAEEF4"/>
        </svg>
    </div>
</section>

<div class="container py-5">
    <div class="row align-items-stretch g-4 mb-5">
        <div class="col-lg-6 rivas-scroll-item">
            <div class="rivas-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h2 class="rivas-h2 mb-3">Nuestra historia</h2>
                    <p class="text-slate mb-3">
                        Nacimos como una iniciativa local para resolver la falta de internet estable en nuestra región. Frente a las limitaciones de los servicios tradicionales, decidimos tender infraestructura propia de fibra óptica hasta tu domicilio.
                    </p>
                    <p class="text-slate mb-4">
                        Hoy operamos una red mantenida por técnicos de la misma región que conocen el terreno y atienden directamente a nuestras familias, escuelas y comercios.
                    </p>
                </div>

                <div class="row g-0 rounded-3 overflow-hidden" style="background-color: #F4F7FB; border: 1px solid #DFE7F1;">
                    <div class="col-4 nosotros-stat" style="border-right: 1px solid #DFE7F1;">
                        <div class="nosotros-stat-num">10+</div>
                        <span class="rivas-text-secondary" style="font-size: 0.82rem;">Localidades</span>
                    </div>
                    <div class="col-4 nosotros-stat" style="border-right: 1px solid #DFE7F1;">
                        <div class="nosotros-stat-num">24–48h</div>
                        <span class="rivas-text-secondary" style="font-size: 0.82rem;">Instalación</span>
                    </div>
                    <div class="col-4 nosotros-stat">
                        <div class="nosotros-stat-num">0</div>
                        <span class="rivas-text-secondary" style="font-size: 0.82rem;">Plazo forzoso</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 d-flex flex-column gap-4 rivas-scroll-item" style="transition-delay: 90ms;">
            <div style="height: 270px; border-radius: 16px; overflow: hidden; border: 1px solid #D5DEE9; box-shadow: 0 16px 36px -22px rgba(4, 27, 58, 0.25);">
                <img src="/img/trabajos/pagina-nosotros.webp"
                     alt="Vista panorámica de las comunidades con cobertura de Rivas Comunicaciones"
                     class="w-100 h-100 object-fit-cover">
            </div>

            <div class="rivas-dark-panel p-4 flex-grow-1" style="border-left: 4px solid var(--rivas-lime);">
                <div class="mb-3">
                    <h3 class="h5 fw-bold text-white mb-1">Nuestra misión</h3>
                    <p class="mb-0" style="color: #C3D5E8; font-size: 0.92rem; line-height: 1.65;">
                        Brindar internet simétrico confiable con soporte técnico local real, impulsando el trabajo, la educación y los negocios en la Costa Chica.
                    </p>
                </div>
                <div class="pt-3" style="border-top: 1px solid rgba(255, 255, 255, 0.14);">
                    <h3 class="h5 fw-bold text-white mb-1">Nuestra visión</h3>
                    <p class="mb-0" style="color: #C3D5E8; font-size: 0.92rem; line-height: 1.65;">
                        Ser el proveedor de referencia en la región, reconocido por nuestra estabilidad, precios transparentes y atención humana directa.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-3">
        <div class="mb-4">
            <h2 class="rivas-h2 mb-1">Cómo entendemos el servicio</h2>
            <p class="text-slate mb-0">Principios simples que guían cada instalación y cada reporte que atendemos.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4 rivas-scroll-item" style="transition-delay: 0ms;">
                <div class="valor-card">
                    <span class="fw-bold d-block mb-2" style="color: var(--rivas-navy); font-size: 0.85rem;">01</span>
                    <h3 class="h5 fw-bold mb-2">Transparencia total</h3>
                    <p class="rivas-text-secondary mb-0">Precios claros con IVA incluido, sin cargos sorpresa, letras chiquitas ni contratos forzosos.</p>
                </div>
            </div>
            <div class="col-md-4 rivas-scroll-item" style="transition-delay: 90ms;">
                <div class="valor-card">
                    <span class="fw-bold d-block mb-2" style="color: var(--rivas-navy); font-size: 0.85rem;">02</span>
                    <h3 class="h5 fw-bold mb-2">Atención directa</h3>
                    <p class="rivas-text-secondary mb-0">Cuando llamas o escribes al 954 124 4399 te atiende nuestro equipo local, sin conmutadores interminables.</p>
                </div>
            </div>
            <div class="col-md-4 rivas-scroll-item" style="transition-delay: 180ms;">
                <div class="valor-card">
                    <span class="fw-bold d-block mb-2" style="color: var(--rivas-navy); font-size: 0.85rem;">03</span>
                    <h3 class="h5 fw-bold mb-2">Red en mejora constante</h3>
                    <p class="rivas-text-secondary mb-0">Invertimos de forma continua en fibra óptica, cajas NAP y equipos WiFi doble banda para mantener la señal estable.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
