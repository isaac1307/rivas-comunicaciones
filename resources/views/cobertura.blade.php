@extends('layouts.app')

@section('title', 'Zonas de Cobertura - Pinotepa Nacional y Comunidades')

@push('styles')
<style>
    .cov-search-pill {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        background-color: #F4F7FB;
        border: 1.5px solid #D5DEE9;
        border-radius: 999px;
        padding: 0.45rem 1.15rem;
        transition: border-color 180ms ease, box-shadow 180ms ease, background-color 180ms ease;
    }

    .cov-search-pill:focus-within {
        background-color: var(--rivas-white);
        border-color: var(--rivas-navy);
        box-shadow: 0 0 0 3px rgba(8, 48, 96, 0.12);
    }

    .cov-search-pill input {
        border: 0;
        outline: 0;
        background: transparent;
        flex: 1 1 auto;
        font-size: 0.95rem;
        color: var(--rivas-ink);
        padding: 0.35rem 0;
    }

    .cov-item-card {
        background-color: #F8FAFD;
        border: 1px solid #DFE7F1;
        border-radius: 12px;
        padding: 1.1rem 1.2rem;
        height: 100%;
        transition: border-color 180ms ease, transform 220ms ease, background-color 180ms ease;
    }

    .cov-item-card:hover {
        background-color: var(--rivas-white);
        border-color: #9FB5D0;
        transform: translateY(-2px);
    }

    .cov-item-card i {
        color: var(--rivas-lime-dark);
    }
</style>
@endpush

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Red Regional Activa</span>
        <h1>Comunidades y zonas de cobertura</h1>
        <p>
            Conectamos hogares, escuelas y negocios con fibra óptica y enlaces dedicados en Pinotepa Nacional, San Juan Colorado, Collantes y comunidades vecinas.
        </p>
    </div>
    <div class="rivas-page-banner-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 42" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,14 C360,16 960,42 1220,30 C1320,25 1385,10 1440,0 L1440,42 L0,42 Z" fill="#EAEEF4"/>
        </svg>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="rivas-card p-4 p-md-5">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                    <div>
                        <h2 class="h4 fw-bold mb-1">Localidades con servicio activo</h2>
                        <span class="rivas-text-secondary">Busca tu comunidad para revisar disponibilidad técnica</span>
                    </div>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #EEF6E0; color: #3D6200;">
                        10 localidades activas
                    </span>
                </div>

                <div class="cov-search-pill mb-4">
                    <i class="bi bi-search text-slate"></i>
                    <input type="text" id="filtroComunidad" placeholder="Escribe tu comunidad (ej. Collantes, San Juan Colorado, La Cruz...)" onkeyup="filtrarComunidades()">
                </div>

                @php
                    $comunidades = [
                        ['nombre' => 'Pinotepa Nacional', 'desc' => 'Cobertura en zona urbana y colonias con fibra óptica simétrica.'],
                        ['nombre' => 'La Cruz Pinotepa Nacional', 'desc' => 'Instalación residencial y comercial disponible con soporte local.'],
                        ['nombre' => 'El Carrizo Pinotepa', 'desc' => 'Cobertura completa en zona de El Carrizo con cuadrilla cercana.'],
                        ['nombre' => 'Piedra Blanca', 'desc' => 'Enlaces estables para hogares, negocios y estudiantes.'],
                        ['nombre' => 'Cerro de la Esperanza (El Chivo)', 'desc' => 'Servicio de alta potencia con línea de vista optimizada.'],
                        ['nombre' => 'Pocitos', 'desc' => 'Conexión continua y estable para familias y comercios.'],
                        ['nombre' => 'Collantes', 'desc' => 'Cobertura amplia en Collantes con instalación en 24 a 48 h.'],
                        ['nombre' => 'La Boquilla', 'desc' => 'Señal estable y soporte técnico presencial ágil.'],
                        ['nombre' => 'Morelos', 'desc' => 'Acceso a paquetes residenciales y comerciales con módem incluido.'],
                        ['nombre' => 'San Juan Colorado', 'desc' => 'Presencia técnica y atención rápida para nuevas contrataciones.'],
                    ];
                @endphp

                <div class="row g-3" id="listaComunidades">
                    @foreach ($comunidades as $com)
                        <div class="col-md-6 item-comunidad">
                            <div class="cov-item-card">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    <h3 class="h6 fw-bold mb-0">{{ $com['nombre'] }}</h3>
                                </div>
                                <p class="rivas-text-secondary mb-0" style="font-size: 0.87rem;">{{ $com['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="sinResultadosComunidad" class="text-center py-4 d-none">
                    <p class="rivas-text-secondary mb-3">No encontramos esa comunidad en la lista. Pregúntanos directamente por WhatsApp para revisar factibilidad.</p>
                    <a href="https://wa.me/529541244399?text=Hola,%20quisiera%20consultar%20si%20tienen%20cobertura%20en%20mi%20comunidad." target="_blank" rel="noopener noreferrer" class="btn btn-brand-primary btn-pill btn-sm">
                        Consultar por WhatsApp
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="rivas-dark-panel p-4 p-md-4 d-flex flex-column" style="border-top: 4px solid var(--rivas-lime);">
                <h3 class="h4 fw-bold text-white mb-2">¿Tu comunidad está cerca?</h3>
                <p class="mb-4" style="color: #C3D5E8; font-size: 0.92rem; line-height: 1.65;">
                    Continuamente ampliamos nodos y enlaces en la Costa Chica. Mándanos tu ubicación por WhatsApp para validar factibilidad en tu domicilio.
                </p>

                <div class="mb-4" style="height: 175px; border-radius: 12px; overflow: hidden; border: 1px solid rgba(255,255,255,0.14);">
                    <img src="/img/trabajos/pagina-cobertura.webp" alt="Vista panorámica de cobertura regional Rivas" class="w-100 h-100 object-fit-cover">
                </div>

                <div class="d-flex flex-column gap-2 mt-auto">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-lime btn-pill w-100">
                        Agendar instalación <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="https://wa.me/529541244399?text=Hola,%20quisiera%20consultar%20si%20llega%20el%20internet%20a%20mi%20comunidad."
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-brand-outline-light btn-pill w-100">
                        <i class="bi bi-whatsapp" style="color: var(--rivas-lime);"></i> Consultar por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function filtrarComunidades() {
        var input = document.getElementById('filtroComunidad').value.toLowerCase().trim();
        var items = document.querySelectorAll('.item-comunidad');
        var visibleCount = 0;
        items.forEach(function (item) {
            var match = item.textContent.toLowerCase().includes(input);
            item.style.display = match ? '' : 'none';
            if (match) visibleCount++;
        });
        var emptyEl = document.getElementById('sinResultadosComunidad');
        if (emptyEl) emptyEl.classList.toggle('d-none', visibleCount > 0);
    }
</script>
@endpush
@endsection
