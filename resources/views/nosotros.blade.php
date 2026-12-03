@extends('layouts.app')

@section('title', 'Nosotros - Acerca de Rivas Comunicaciones')

@section('content')
<section class="rivas-page-header-light">
    <div class="container">
        <span class="rivas-kicker mb-2">Acerca de Nosotros</span>
        <h1 class="rivas-h1 mb-3">Conectando la Costa Chica con tecnología y cercanía.</h1>
        <p class="text-slate mb-0" style="max-width: 720px;">
            Somos Rivas Comunicaciones, un Proveedor de Servicios de Internet (ISP) regional comprometido con llevar fibra óptica de alta velocidad y soporte técnico humano directo a tu puerta.
        </p>
    </div>
</section>

<div class="container py-5">
    <!-- Historia y Fotografía Real -->
    <div class="row align-items-center g-5 mb-5">
        <div class="col-lg-6">
            <h2 class="rivas-h2 mb-3">Nuestra Trayectoria</h2>
            <p class="text-slate mb-3">
                Nacimos como una iniciativa local para solucionar la falta de conectividad confiable en nuestra región. Frente a las limitaciones de las compañías tradicionales, decidimos desplegar infraestructura propia de fibra óptica dedicada hasta el hogar (FTTH).
            </p>
            <p class="text-slate mb-4">
                Hoy contamos con una red moderna, redundante y monitoreada por ingenieros y técnicos locales que conocen y entienden las necesidades de nuestras familias y negocios.
            </p>

            <div class="row g-0 rivas-surface overflow-hidden">
                <div class="col-4 p-3 text-center" style="border-right: 1px solid var(--rivas-border);">
                    <div class="fs-3 fw-bold text-primary mb-0">99.8%</div>
                    <span class="rivas-text-secondary">Uptime Red</span>
                </div>
                <div class="col-4 p-3 text-center" style="border-right: 1px solid var(--rivas-border);">
                    <div class="fs-3 fw-bold text-dark mb-0">100%</div>
                    <span class="rivas-text-secondary">Fibra Óptica</span>
                </div>
                <div class="col-4 p-3 text-center">
                    <div class="fs-3 fw-bold text-dark mb-0">24/7</div>
                    <span class="rivas-text-secondary">Soporte Local</span>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="rivas-photo-frame mb-4" style="height: 290px;">
                <img src="/img/trabajos/pagina-nosotros.webp"
                     alt="Vista panorámica de las comunidades con cobertura de Rivas Comunicaciones"
                     class="w-100 h-100 object-fit-cover"
                     width="800"
                     height="500">
            </div>

            <div class="rivas-dark-panel p-4 text-white">
                <div class="mb-3">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-bullseye" style="color: var(--rivas-cyan);"></i>
                        <h5 class="fw-semibold text-white mb-0">Nuestra Misión</h5>
                    </div>
                    <p class="rivas-text-secondary mb-0" style="color: #94A3B8; line-height: 1.65;">
                        Brindar acceso a internet simétrico de alta velocidad con la mejor estabilidad y soporte técnico personalizado, impulsando el desarrollo y bienestar de nuestras comunidades en la Costa Chica.
                    </p>
                </div>
                <div class="pt-3" style="border-top: 1px solid var(--rivas-dark-surface);">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <i class="bi bi-eye" style="color: var(--rivas-cyan);"></i>
                        <h5 class="fw-semibold text-white mb-0">Nuestra Visión</h5>
                    </div>
                    <p class="rivas-text-secondary mb-0" style="color: #94A3B8; line-height: 1.65;">
                        Consolidarnos como el ISP referente en la región, reconocidos por nuestra innovación tecnológica, transparencia comercial y trato humano cercano.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Valores Fundamentales (Editorial Limpio) -->
    <div class="pt-5" style="border-top: 1px solid var(--rivas-border);">
        <div class="mb-4">
            <span class="rivas-kicker mb-2">Cultura Corporativa</span>
            <h2 class="rivas-h2 mb-2">Nuestros Valores Fundamentales</h2>
            <p class="text-slate mb-0">Principios que guían nuestro trabajo técnico y atención diaria.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="rivas-surface p-4 h-100">
                    <i class="bi bi-gem text-primary fs-4 d-block mb-3"></i>
                    <h3 class="rivas-h3 mb-2">Transparencia Total</h3>
                    <p class="rivas-text-secondary mb-0">Precios claros con IVA incluido, sin cobros sorpresa, letras pequeñas ni contratos con cláusulas forzosas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rivas-surface p-4 h-100">
                    <i class="bi bi-people text-primary fs-4 d-block mb-3"></i>
                    <h3 class="rivas-h3 mb-2">Cercanía y Empatía</h3>
                    <p class="rivas-text-secondary mb-0">Atención técnica directa. Cuando te comunicas, te atiende un técnico de la región sin conmutadores automatizados interminables.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="rivas-surface p-4 h-100">
                    <i class="bi bi-gear-wide-connected text-primary fs-4 d-block mb-3"></i>
                    <h3 class="rivas-h3 mb-2">Innovación Continua</h3>
                    <p class="rivas-text-secondary mb-0">Inversión constante en servidores locales, anillos troncales de fibra y enrutadores Gigabit de última generación.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
