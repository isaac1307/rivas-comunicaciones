<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rivas Comunicaciones') | Internet de Alta Velocidad en Pinotepa y Comunidades</title>
    <link rel="icon" type="image/svg+xml" href="/img/logo.svg">

    <!-- Tipografía Principal Única: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons (Estilo Lineal Único) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --rivas-font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

            /* Paleta Oficial RIVAS — Starlink × Ubiquiti */
            --rivas-obsidian: #090D12;
            --rivas-midnight: #111923;
            --rivas-arctic: #F5F7FA;
            --rivas-white: #FFFFFF;
            --rivas-blue: #1769FF;
            --rivas-blue-hover: #0F56DB;
            --rivas-cyan: #39BDF8;
            --rivas-green: #8BC53F;
            --rivas-slate: #64748B;
            --rivas-border: #DCE3EB;
            --rivas-dark-surface: #202B38;

            /* Alias de compatibilidad */
            --rc-primary: var(--rivas-blue);
            --rc-dark: var(--rivas-obsidian);
            --rc-border: var(--rivas-border);
            --rc-bg: var(--rivas-arctic);
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: var(--rivas-font);
            color: var(--rivas-obsidian);
            background-color: var(--rivas-arctic);
            font-size: 1.0625rem; /* 17px texto principal */
            line-height: 1.65;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Jerarquía Tipográfica Exacta */
        h1, .rivas-h1 {
            font-family: var(--rivas-font);
            font-size: clamp(2.25rem, 4.4vw, 4rem); /* 64px escritorio */
            font-weight: 700;
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: var(--rivas-obsidian);
        }

        h2, .rivas-h2 {
            font-family: var(--rivas-font);
            font-size: clamp(1.75rem, 3.1vw, 2.75rem); /* 44px escritorio */
            font-weight: 650;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: var(--rivas-obsidian);
        }

        h3, .rivas-h3 {
            font-family: var(--rivas-font);
            font-size: 1.5rem; /* 24px */
            font-weight: 600;
            line-height: 1.25;
            letter-spacing: -0.015em;
            color: var(--rivas-obsidian);
        }

        h4, h5, h6 {
            font-family: var(--rivas-font);
            font-weight: 600;
            color: var(--rivas-obsidian);
        }

        .rivas-text-secondary {
            font-size: 0.875rem; /* 14px */
            color: var(--rivas-slate);
        }

        .rivas-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--rivas-blue);
        }

        .rivas-kicker-dark {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--rivas-cyan);
        }

        .main-content {
            flex: 1 0 auto;
        }

        /* =========================================================
           HEADER BLANCO, LIMPIO Y SOFISTICADO
           ========================================================= */
        .site-navbar {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--rivas-border);
            padding-top: 0.75rem;
            padding-bottom: 0.75rem;
            transition: box-shadow 200ms ease, border-color 200ms ease;
        }

        .site-navbar.is-scrolled {
            box-shadow: 0 6px 20px -10px rgba(9, 13, 18, 0.14);
            border-bottom-color: #CBD5E1;
        }

        .site-navbar .nav-link {
            color: #334155;
            font-size: 0.9375rem;
            font-weight: 500;
            padding: 0.55rem 0.9rem;
            border-radius: 6px;
            position: relative;
            transition: color 200ms ease, background-color 200ms ease;
        }

        .site-navbar .nav-link::after {
            content: '';
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0.2rem;
            height: 2px;
            background-color: var(--rivas-blue);
            transform: scaleX(0);
            transform-origin: center;
            transition: transform 200ms ease;
        }

        .site-navbar .nav-link:hover {
            color: var(--rivas-obsidian);
        }

        .site-navbar .nav-link:hover::after,
        .site-navbar .nav-link.active::after {
            transform: scaleX(1);
        }

        .site-navbar .nav-link.active {
            color: var(--rivas-blue);
            font-weight: 600;
        }

        .nav-divider {
            width: 1px;
            height: 24px;
            background-color: var(--rivas-border);
        }

        .btn-nav-support {
            min-height: 40px;
            padding: 0.45rem 0.85rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--rivas-obsidian);
            background-color: transparent;
            border: 1px solid transparent;
            border-radius: 6px;
        }

        .btn-nav-support:hover,
        .btn-nav-support:focus-visible,
        .btn-nav-support[aria-expanded="true"] {
            background-color: var(--rivas-arctic);
            border-color: var(--rivas-border);
            color: var(--rivas-obsidian);
        }

        .btn-nav-admin {
            width: 40px;
            height: 40px;
            min-height: 40px;
            padding: 0;
            border-radius: 6px;
            border: 1px solid var(--rivas-border);
            color: var(--rivas-slate);
            background-color: var(--rivas-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 200ms ease, border-color 200ms ease, background-color 200ms ease;
        }

        .btn-nav-admin:hover {
            color: var(--rivas-blue);
            border-color: var(--rivas-blue);
            background-color: var(--rivas-arctic);
        }

        .site-navbar .dropdown-menu {
            border: 1px solid var(--rivas-border);
            border-radius: 8px;
            box-shadow: 0 10px 28px -8px rgba(9, 13, 18, 0.14);
            padding: 0.5rem;
            min-width: 230px;
        }

        .site-navbar .dropdown-item {
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--rivas-obsidian);
        }

        .site-navbar .dropdown-item:hover {
            background-color: var(--rivas-arctic);
            color: var(--rivas-blue);
        }

        @media (max-width: 991.98px) {
            .site-navbar .nav-link::after {
                display: none;
            }
            .site-navbar .nav-link.active {
                background-color: var(--rivas-arctic);
            }
            .nav-actions-mobile {
                border-top: 1px solid var(--rivas-border);
                margin-top: 0.75rem;
                padding-top: 1rem !important;
            }
        }

        /* =========================================================
           BOTONES (~48px, #1769FF, RADIOS 6-8px, TRANSICIÓN 200ms)
           ========================================================= */
        .btn {
            font-family: var(--rivas-font);
            font-weight: 600;
            font-size: 0.9375rem;
            min-height: 48px;
            padding: 0.65rem 1.4rem;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 200ms ease;
        }

        .btn-sm {
            min-height: 40px;
            padding: 0.45rem 1rem;
            font-size: 0.875rem;
            border-radius: 6px;
        }

        .btn-lg {
            min-height: 52px;
            padding: 0.8rem 1.75rem;
            font-size: 1rem;
        }

        .btn-primary,
        .btn-brand-primary {
            background-color: var(--rivas-blue) !important;
            border: 1px solid var(--rivas-blue) !important;
            color: var(--rivas-white) !important;
        }

        .btn-primary:hover,
        .btn-brand-primary:hover,
        .btn-primary:focus-visible,
        .btn-brand-primary:focus-visible {
            background-color: var(--rivas-blue-hover) !important;
            border-color: var(--rivas-blue-hover) !important;
            color: var(--rivas-white) !important;
            box-shadow: 0 0 0 3px rgba(23, 105, 255, 0.22) !important;
        }

        .btn-brand-outline-light {
            background-color: transparent !important;
            border: 1px solid rgba(255, 255, 255, 0.45) !important;
            color: var(--rivas-white) !important;
        }

        .btn-brand-outline-light:hover,
        .btn-brand-outline-light:focus-visible {
            background-color: var(--rivas-white) !important;
            border-color: var(--rivas-white) !important;
            color: var(--rivas-obsidian) !important;
        }

        .btn-outline-primary {
            background-color: var(--rivas-white) !important;
            border: 1px solid var(--rivas-border) !important;
            color: var(--rivas-obsidian) !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus-visible {
            background-color: var(--rivas-arctic) !important;
            border-color: var(--rivas-blue) !important;
            color: var(--rivas-blue) !important;
        }

        /* =========================================================
           SUPERFICIES (BORDES 1px, RADIOS 8-12px, SOMBRAS DISCRETAS)
           ========================================================= */
        .rivas-surface {
            background-color: var(--rivas-white);
            border: 1px solid var(--rivas-border);
            border-radius: 10px;
            box-shadow: 0 1px 3px rgba(9, 13, 18, 0.04);
        }

        .rivas-dark-panel {
            background-color: var(--rivas-midnight);
            border: 1px solid var(--rivas-dark-surface);
            border-radius: 10px;
        }

        .rivas-page-header-dark {
            background-color: var(--rivas-obsidian);
            border-bottom: 1px solid var(--rivas-dark-surface);
            padding: 4.5rem 0 3.75rem;
        }

        .rivas-page-header-light {
            background-color: var(--rivas-white);
            border-bottom: 1px solid var(--rivas-border);
            padding: 4rem 0 3.25rem;
        }

        /* =========================================================
           FORMULARIOS ACCESIBLES Y LIMPIOS
           ========================================================= */
        .form-control,
        .form-select {
            min-height: 46px;
            border: 1px solid var(--rivas-border);
            border-radius: 6px;
            color: var(--rivas-obsidian);
            font-size: 0.95rem;
            padding: 0.625rem 0.9rem;
            background-color: var(--rivas-white);
            transition: border-color 200ms ease, box-shadow 200ms ease;
        }

        textarea.form-control {
            min-height: 120px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rivas-blue);
            box-shadow: 0 0 0 3px rgba(23, 105, 255, 0.16);
        }

        .input-group-text {
            border: 1px solid var(--rivas-border);
            border-radius: 6px;
            background-color: var(--rivas-arctic);
            color: var(--rivas-slate);
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--rivas-obsidian);
        }

        /* Helpers */
        .text-primary { color: var(--rivas-blue) !important; }
        .bg-primary { background-color: var(--rivas-blue) !important; }
        .bg-primary-subtle { background-color: #EAF2FF !important; color: var(--rivas-blue) !important; }
        .border-primary { border-color: var(--rivas-blue) !important; }
        .text-slate { color: var(--rivas-slate) !important; }

        /* =========================================================
           TARJETAS DE PLANES (LIMPIAS SOBRE FONDO CLARO)
           ========================================================= */
        .rivas-plan-card {
            background-color: var(--rivas-white);
            border: 1px solid var(--rivas-border);
            border-radius: 10px;
            transition: border-color 200ms ease, box-shadow 200ms ease;
        }

        .rivas-plan-card:hover {
            border-color: #B8C7D9;
            box-shadow: 0 8px 24px -12px rgba(9, 13, 18, 0.1);
        }

        .rivas-plan-card.rivas-plan-featured {
            border: 1px solid var(--rivas-blue);
            border-top: 3px solid var(--rivas-blue);
            box-shadow: 0 12px 30px -14px rgba(23, 105, 255, 0.18);
        }

        /* Botón Flotante WhatsApp — Sobrio y Accesible */
        .whatsapp-float {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            background-color: var(--rivas-obsidian);
            border: 1px solid var(--rivas-dark-surface);
            color: var(--rivas-white);
            border-radius: 8px;
            min-height: 46px;
            padding: 0 16px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 20px -6px rgba(9, 13, 18, 0.35);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: background-color 200ms ease, border-color 200ms ease;
        }

        .whatsapp-float i {
            color: var(--rivas-green);
            font-size: 1.15rem;
        }

        .whatsapp-float:hover {
            color: var(--rivas-white);
            background-color: var(--rivas-midnight);
            border-color: var(--rivas-green);
        }

        /* =========================================================
           FOOTER — OBSIDIAN BLACK (#090D12)
           ========================================================= */
        footer.site-footer {
            background-color: var(--rivas-obsidian) !important;
            color: #94A3B8;
            border-top: 1px solid var(--rivas-dark-surface);
            margin-top: auto;
            flex-shrink: 0;
        }

        footer.site-footer a {
            color: #CBD5E1;
            text-decoration: none;
            transition: color 200ms ease;
        }

        footer.site-footer a:hover {
            color: var(--rivas-white);
        }

        footer.site-footer .footer-bottom {
            background-color: var(--rivas-midnight);
            border-top: 1px solid var(--rivas-dark-surface);
        }

        @media (max-width: 767.98px) {
            body { font-size: 1rem; }
            .rivas-page-header-dark,
            .rivas-page-header-light {
                padding: 2.75rem 0 2.25rem;
            }
        }
    </style>
    @include('partials.motion')
    @stack('styles')
</head>
<body>

    <!-- HEADER: Blanco, limpio, sofisticado -->
    <nav id="siteNavbar" class="navbar navbar-expand-lg site-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center py-0" href="{{ route('home') }}">
                <img src="/img/logo.svg" alt="Rivas Comunicaciones" height="42" class="d-inline-block">
            </a>

            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Navegación móvil">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1 pt-3 pt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('planes.index') ? 'active' : '' }}" href="{{ route('planes.index') }}">Planes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('promociones.index') ? 'active' : '' }}" href="{{ route('promociones.index') }}">Promociones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('cobertura') ? 'active' : '' }}" href="{{ route('cobertura') }}">Cobertura</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nosotros') ? 'active' : '' }}" href="{{ route('nosotros') }}">Nosotros</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}" href="{{ route('contacto') }}">Contacto</a>
                    </li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 gap-lg-2 nav-actions-mobile">
                    <div class="nav-divider d-none d-lg-block me-1"></div>

                    <div class="dropdown">
                        <button class="btn btn-nav-support dropdown-toggle w-100 w-lg-auto justify-content-between justify-content-lg-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span><i class="bi bi-headset text-primary me-1"></i> Soporte</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('tickets.create') }}">
                                    <i class="bi bi-ticket-perforated me-2 text-primary"></i>Levantar Ticket
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><h6 class="dropdown-header small text-slate">Línea Técnica y Ventas</h6></li>
                            <li>
                                <a class="dropdown-item py-2 fw-semibold text-dark" href="tel:9541234567">
                                    <i class="bi bi-telephone me-2 text-primary"></i>(954) 123-4567
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <a href="{{ route('reservaciones.create') }}" class="btn btn-sm btn-brand-primary px-3 flex-grow-1 flex-lg-grow-0" style="min-height: 42px;">
                            Contratar Ahora <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ route('admin.login') }}" class="btn-nav-admin flex-shrink-0" title="Acceso Administrativo" aria-label="Acceso Administrativo">
                            <i class="bi bi-shield-lock"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Notificaciones Flash (solo si existen) -->
    @if (session('success') || session('error') || $errors->any())
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #ECFDF5; color: #065F46; border-left: 4px solid #8BC53F !important;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626 !important;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626 !important;">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-circle me-2 fs-5 mt-1"></i>
                        <div>
                            <strong>Por favor verifique los siguientes errores:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- Contenido Principal -->
    <main class="main-content">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Botón Flotante de WhatsApp -->
    <a href="https://wa.me/529541234567?text=Hola%20Rivas%20Comunicaciones,%20me%20gustar%C3%ADa%20consultar%20cobertura%20en%20mi%20comunidad."
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       title="Escríbenos por WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="d-none d-sm-inline">WhatsApp</span>
    </a>

    <!-- FOOTER: Obsidian Black (#090D12) -->
    <footer class="site-footer">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <div class="mb-4">
                        <div class="px-3 py-2 bg-white rounded-2 d-inline-block">
                            <img src="/img/logo.svg" alt="Rivas Comunicaciones" height="32" class="d-block">
                        </div>
                    </div>
                    <p class="rivas-text-secondary mb-4" style="color: #94A3B8; max-width: 340px; line-height: 1.7;">
                        Infraestructura regional de telecomunicaciones. Conectamos hogares, comercios y escuelas en Pinotepa Nacional, San Juan Colorado, Collantes, El Carrizo, Piedra Blanca y localidades de la región.
                    </p>
                    <div class="d-inline-flex align-items-center gap-2 small">
                        <span class="status-dot"></span>
                        <span class="text-white fw-medium" style="font-size: 0.84rem;">Red regional operativa</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing: 0.08em;">Servicios</h6>
                    <ul class="list-unstyled rivas-text-secondary d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('planes.index') }}">Internet Residencial</a></li>
                        <li><a href="{{ route('planes.index') }}">Internet Comercial</a></li>
                        <li><a href="{{ route('promociones.index') }}">Promociones Vigentes</a></li>
                        <li><a href="{{ route('reservaciones.create') }}">Agendar Instalación</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing: 0.08em;">Atención al Cliente</h6>
                    <ul class="list-unstyled rivas-text-secondary d-flex flex-column gap-2 mb-0">
                        <li><a href="{{ route('tickets.create') }}">Levantar Ticket Técnico</a></li>
                        <li><a href="{{ route('cobertura') }}">Zonas de Cobertura</a></li>
                        <li><a href="{{ route('nosotros') }}">Nosotros</a></li>
                        <li><a href="{{ route('contacto') }}">Contacto</a></li>
                        <li><a href="{{ route('admin.login') }}">Acceso Administrativo</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-semibold mb-3 small text-uppercase" style="letter-spacing: 0.08em;">Contacto</h6>
                    <ul class="list-unstyled rivas-text-secondary d-flex flex-column gap-2 mb-0" style="color: #94A3B8;">
                        <li><i class="bi bi-geo-alt me-2" style="color: var(--rivas-cyan);"></i>Pinotepa Nacional y Costa Chica</li>
                        <li><i class="bi bi-telephone me-2" style="color: var(--rivas-cyan);"></i>(954) 123-4567</li>
                        <li><i class="bi bi-whatsapp me-2" style="color: var(--rivas-green);"></i>WhatsApp: (954) 123-4567</li>
                        <li><i class="bi bi-envelope me-2" style="color: var(--rivas-cyan);"></i>contacto@rivascomunicaciones.com</li>
                        <li><i class="bi bi-clock me-2" style="color: var(--rivas-cyan);"></i>Lun a Sáb: 8:00 AM – 8:00 PM</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom py-3">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 rivas-text-secondary" style="color: #64748B;">
                <span>&copy; {{ date('Y') }} Rivas Comunicaciones. Todos los derechos reservados.</span>
                <span>Fibra Óptica Simétrica · Planes desde $300/mes · Soporte Técnico Local</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        (function () {
            var nav = document.getElementById('siteNavbar');
            if (!nav) return;
            var onScroll = function () {
                nav.classList.toggle('is-scrolled', window.scrollY > 8);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();
        })();
    </script>
    @stack('scripts')
</body>
</html>
