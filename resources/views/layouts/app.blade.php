<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rivas Comunicaciones') | Internet de Alta Velocidad en Pinotepa y Comunidades</title>
    
    <!-- Google Fonts: Outfit (Titulares de alta gama) & Plus Jakarta Sans (Lectura clara) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <style>
        :root {
            --rc-font-display: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif;
            --rc-font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --rc-primary: #1d4ed8;
            --rc-primary-dark: #1e40af;
            --rc-primary-light: #eff6ff;
            --rc-accent: #0284c7;
            --rc-dark: #0a1128;
            --rc-dark-surface: #101935;
            --rc-dark-card: #152244;
            --rc-ink: #0f172a;
            --rc-body: #334155;
            --rc-muted: #64748b;
            --rc-border: #e2e8f0;
            --rc-border-dark: rgba(255, 255, 255, 0.08);
            --rc-surface: #ffffff;
            --rc-bg: #f6f8fb;
            --rc-bg-soft: #f1f4f9;
            --rc-emerald: #10b981;
            --rc-emerald-subtle: #ecfdf5;
        }

        body {
            font-family: var(--rc-font-body);
            color: var(--rc-body);
            background-color: var(--rc-bg);
            font-size: 1rem;
            line-height: 1.65;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        h1, h2, h3, h4, h5, h6,
        .display-1, .display-2, .display-3, .display-4, .display-5, .display-6,
        .navbar-brand-logo {
            font-family: var(--rc-font-display);
            letter-spacing: -0.025em;
            color: var(--rc-ink);
            font-weight: 700;
        }

        .main-content {
            flex: 1 0 auto;
        }

        /* Main Navbar - Minimalista y Claro */
        .site-navbar {
            background-color: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.85);
            box-shadow: 0 1px 4px 0 rgba(15, 23, 42, 0.04);
            transition: all 200ms ease;
        }

        .navbar-brand-logo {
            font-weight: 800;
            letter-spacing: -0.03em;
            color: #0f172a;
        }

        .site-navbar .nav-link {
            color: #475569;
            font-weight: 500;
            font-size: 0.925rem;
            padding: 0.5rem 0.85rem;
            border-radius: 0.5rem;
            transition: color 150ms ease, background-color 150ms ease;
        }

        .site-navbar .nav-link:hover {
            color: #0f172a;
            background-color: #f1f5f9;
        }

        .site-navbar .nav-link.active {
            color: var(--rc-primary);
            font-weight: 600;
            background-color: var(--rc-primary-light);
        }

        /* Global Button Redesign: Boutique, Tactile & High-End */
        .btn {
            font-weight: 600;
            letter-spacing: -0.015em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.75rem;
            transition: all 220ms cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
        }

        .btn i {
            transition: transform 200ms ease;
        }

        .btn:hover i.bi-arrow-right {
            transform: translateX(3px);
        }

        .btn:hover i.bi-calendar-check,
        .btn:hover i.bi-whatsapp,
        .btn:hover i.bi-headset {
            transform: scale(1.1);
        }

        .btn:active:not(:disabled) {
            transform: translateY(1px) scale(0.99);
        }

        .btn-lg {
            padding: 0.75rem 1.6rem;
            font-size: 1.025rem;
            border-radius: 0.85rem;
        }

        .btn-sm {
            padding: 0.42rem 1rem;
            font-size: 0.85rem;
            border-radius: 0.6rem;
        }

        /* Primary Brand Button: Con bevel de luz superior y glow de fibra óptica */
        .btn-primary,
        .btn-brand-primary {
            background: linear-gradient(180deg, #2563eb 0%, #1d4ed8 100%) !important;
            border: 1px solid #1e40af !important;
            color: #ffffff !important;
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.28), 0 1px 2px 0 rgba(15, 23, 42, 0.1), 0 6px 16px -2px rgba(29, 78, 216, 0.35) !important;
            text-shadow: 0 1px 2px rgba(15, 23, 42, 0.25);
        }

        .btn-primary:hover,
        .btn-brand-primary:hover,
        .btn-primary:focus,
        .btn-brand-primary:focus {
            background: linear-gradient(180deg, #3b82f6 0%, #1d4ed8 100%) !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.4), 0 3px 6px 0 rgba(15, 23, 42, 0.1), 0 12px 24px -4px rgba(29, 78, 216, 0.45) !important;
        }

        .btn-primary:active,
        .btn-brand-primary:active {
            transform: translateY(1px) scale(0.99) !important;
            box-shadow: inset 0 2px 4px 0 rgba(0, 0, 0, 0.25), 0 1px 2px 0 rgba(15, 23, 42, 0.05) !important;
        }

        /* Glassmorphism Button: Para fondos oscuros o Hero con blur y brillo */
        .btn-brand-outline-light {
            background: rgba(255, 255, 255, 0.09) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border: 1px solid rgba(255, 255, 255, 0.28) !important;
            color: #ffffff !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.2), 0 2px 6px rgba(0, 0, 0, 0.12) !important;
        }

        .btn-brand-outline-light:hover {
            background: rgba(255, 255, 255, 0.18) !important;
            border-color: rgba(255, 255, 255, 0.5) !important;
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.35), 0 8px 20px rgba(0, 0, 0, 0.2) !important;
        }

        /* Outline Button en Fondos Claros */
        .btn-outline-primary {
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            color: #1e293b !important;
            box-shadow: 0 1px 2px 0 rgba(15, 23, 42, 0.04) !important;
        }

        .btn-outline-primary:hover {
            background-color: #f8fafc !important;
            border-color: var(--rc-primary) !important;
            color: var(--rc-primary) !important;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px -2px rgba(29, 78, 216, 0.14) !important;
        }

        /* Helpers de Colores Bootstrap */
        .text-primary {
            color: var(--rc-primary) !important;
        }
        .bg-primary {
            background-color: var(--rc-primary) !important;
        }
        .bg-primary-subtle {
            background-color: var(--rc-primary-light) !important;
            color: var(--rc-primary) !important;
        }
        .border-primary {
            border-color: var(--rc-primary) !important;
        }

        /* Elegant Cards */
        .card-plan {
            transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
            border: 1px solid var(--rc-border);
            border-radius: 1rem;
            background-color: var(--rc-surface);
        }
        @media (hover: hover) and (pointer: fine) {
            .card-plan:hover {
                transform: translateY(-4px);
                box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.08), 0 8px 16px -6px rgba(15, 23, 42, 0.04);
                border-color: #cbd5e1;
            }
        }

        .badge-speed {
            background-color: var(--rc-primary-light);
            color: var(--rc-primary);
            font-weight: 700;
            border-radius: 9999px;
            padding: 0.4rem 0.9rem;
            font-size: 0.8125rem;
            letter-spacing: -0.01em;
            display: inline-flex;
            align-items: center;
        }

        /* Floating WhatsApp Button - Premium Tactile Pill */
        .whatsapp-float {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            background: linear-gradient(180deg, #2ae06d 0%, #20b858 100%);
            border: 1px solid #1ba34e;
            color: #ffffff;
            border-radius: 9999px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.4), 0 8px 24px -2px rgba(37, 211, 102, 0.45), 0 2px 6px rgba(0, 0, 0, 0.1);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            letter-spacing: -0.01em;
            transition: all 220ms cubic-bezier(0.16, 1, 0.3, 1);
        }
        .whatsapp-float:hover {
            color: #ffffff;
            transform: translateY(-3px) scale(1.02);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.55), 0 14px 30px -4px rgba(37, 211, 102, 0.55), 0 4px 10px rgba(0, 0, 0, 0.15);
            background: linear-gradient(180deg, #34eb77 0%, #20b858 100%);
        }
        .whatsapp-float:active {
            transform: translateY(0) scale(0.98);
        }
        .whatsapp-float i {
            font-size: 1.25rem;
            transition: transform 200ms ease;
        }
        .whatsapp-float:hover i {
            transform: scale(1.15) rotate(-5deg);
        }

        /* Footer */
        footer {
            background-color: var(--rc-dark);
            color: #94a3b8;
            border-top: 1px solid var(--rc-border-dark);
        }
        footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 150ms ease;
        }
        footer a:hover {
            color: #60a5fa;
        }

        /* Temas de Color para Tarjetas de Planes */
        .card-plan-emerald {
            border-top: 5px solid #10b981 !important;
            border-color: #d1fae5 !important;
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.08) !important;
        }
        .card-plan-blue {
            border-top: 5px solid #2563eb !important;
            border-color: #bfdbfe !important;
            box-shadow: 0 14px 34px rgba(37, 99, 235, 0.14) !important;
            transform: translateY(-4px);
        }
        .card-plan-purple {
            border-top: 5px solid #8b5cf6 !important;
            border-color: #ede9fe !important;
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.08) !important;
        }

        .btn-theme-emerald {
            background: linear-gradient(180deg, #10b981 0%, #059669 100%) !important;
            color: #ffffff !important;
            border: 1px solid #047857 !important;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
            border-radius: 0.625rem;
            transition: all 200ms cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .btn-theme-emerald:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.4) !important;
            color: #ffffff !important;
        }

        .btn-theme-purple {
            background: linear-gradient(180deg, #8b5cf6 0%, #6d28d9 100%) !important;
            color: #ffffff !important;
            border: 1px solid #5b21b6 !important;
            box-shadow: 0 4px 14px rgba(139, 92, 246, 0.32), inset 0 1px 0 rgba(255, 255, 255, 0.3) !important;
            border-radius: 0.625rem;
            transition: all 200ms cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .btn-theme-purple:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.42), inset 0 1px 0 rgba(255, 255, 255, 0.4) !important;
            color: #ffffff !important;
        }
    </style>
    @include('partials.motion')
    @stack('styles')
</head>
<body>

    <!-- Navegación Principal - Minimalista y Clara -->
    <nav class="navbar navbar-expand-lg site-navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white" style="background-color: var(--rc-primary); width: 36px; height: 36px; box-shadow: 0 4px 10px rgba(29, 78, 216, 0.25);">
                    <i class="bi bi-broadcast fs-5"></i>
                </span>
                <span class="navbar-brand-logo fs-5">Rivas <span class="fw-normal text-muted">|</span> <span class="fw-semibold text-secondary fs-6">Comunicaciones</span></span>
            </a>
            
            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Navegación móvil">
                <i class="bi bi-list fs-2 text-dark"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 pt-2 pt-lg-0">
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

                <div class="d-flex align-items-center gap-3 pt-2 pt-lg-0">
                    <!-- Soporte Dropdown Limpio -->
                    <div class="dropdown">
                        <button class="btn btn-sm btn-link text-decoration-none text-secondary fw-semibold dropdown-toggle p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-headset me-1 text-primary"></i> Soporte
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border shadow-sm py-2" style="border-color: var(--rc-border) !important; border-radius: 0.75rem;">
                            <li><a class="dropdown-item py-2 small" href="{{ route('tickets.create') }}"><i class="bi bi-ticket-perforated me-2 text-primary"></i> Levantar Ticket</a></li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li><h6 class="dropdown-header text-uppercase small text-muted" style="font-size: 0.7rem;">Línea Técnica y Ventas</h6></li>
                            <li><span class="dropdown-item-text small fw-semibold text-dark"><i class="bi bi-telephone-fill me-2 text-success"></i> (954) 123-4567</span></li>
                        </ul>
                    </div>

                    <!-- Botón Principal Único y Elegante -->
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-sm btn-brand-primary px-3 py-2">
                        <i class="bi bi-calendar-check me-1"></i> Contratar Ahora
                    </a>

                    <!-- Enlace Admin Discreto -->
                    <a href="{{ route('admin.login') }}" class="text-secondary p-1" title="Acceso Administrativo" style="opacity: 0.5;">
                        <i class="bi bi-shield-lock"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Notificaciones Flash -->
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #ecfdf5; color: #065f46; border-left: 4px solid #10b981 !important;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-5 text-success"></i>
                    <div>{{ session('success') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5 text-danger"></i>
                    <div>{{ session('error') }}</div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3" role="alert" style="background-color: #fef2f2; color: #991b1b; border-left: 4px solid #ef4444 !important;">
                <div class="d-flex align-items-start">
                    <i class="bi bi-exclamation-circle-fill me-2 fs-5 text-danger mt-1"></i>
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

    <!-- Contenido Principal -->
    <main class="main-content">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Botón Flotante de WhatsApp para atención rápida y humana -->
    <a href="https://wa.me/529541234567?text=Hola%20Rivas%20Comunicaciones,%20me%20gustar%C3%ADa%20consultar%20cobertura%20en%20mi%20comunidad." 
       class="whatsapp-float d-flex align-items-center" 
       target="_blank" 
       rel="noopener noreferrer" 
       title="Escríbenos por WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="d-none d-sm-inline">Atención WhatsApp</span>
    </a>

    <!-- Pie de Página Elegante -->
    <footer class="py-5 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 text-white" style="background-color: var(--rc-primary); width: 34px; height: 34px;">
                            <i class="bi bi-broadcast"></i>
                        </span>
                        <h5 class="text-white fw-bold mb-0">Rivas Comunicaciones</h5>
                    </div>
                    <p class="small text-secondary mb-3" style="line-height: 1.7;">
                        Proveedor local de infraestructura de telecomunicaciones. Conectamos hogares, comercios y escuelas en Pinotepa Nacional, San Juan Colorado, Collantes, El Carrizo, Piedra Blanca y localidades de la región con internet de alta velocidad y estabilidad continua.
                    </p>
                    <div class="d-flex align-items-center gap-2 text-secondary small">
                        <span class="status-dot"></span>
                        <span class="text-light">Centro de Operaciones y Monitoreo Activo</span>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing: 0.05em;">Servicios</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('planes.index') }}">Internet Residencial</a></li>
                        <li><a href="{{ route('planes.index') }}">Internet Comercial</a></li>
                        <li><a href="{{ route('promociones.index') }}">Promociones Vigentes</a></li>
                        <li><a href="{{ route('reservaciones.create') }}">Agendar Instalación</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 col-6">
                    <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing: 0.05em;">Atención al Cliente</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('tickets.create') }}"><i class="bi bi-ticket-perforated me-1"></i> Levantar Ticket Técnico</a></li>
                        <li><a href="{{ route('cobertura') }}"><i class="bi bi-geo-alt me-1"></i> Zonas de Cobertura</a></li>
                        <li><a href="{{ route('contacto') }}"><i class="bi bi-envelope me-1"></i> Buzón de Contacto</a></li>
                        <li><a href="{{ route('admin.login') }}"><i class="bi bi-shield-lock me-1"></i> Acceso Administrativo</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h6 class="text-white fw-bold mb-3 small text-uppercase" style="letter-spacing: 0.05em;">Cobertura y Contacto</h6>
                    <ul class="list-unstyled small text-secondary d-flex flex-column gap-2">
                        <li><i class="bi bi-geo-alt-fill text-primary me-2"></i> Pinotepa Nacional y Comunidades de la Región</li>
                        <li><i class="bi bi-telephone-fill text-primary me-2"></i> Línea: (954) 123-4567</li>
                        <li><i class="bi bi-whatsapp text-success me-2"></i> WhatsApp: (954) 123-4567</li>
                        <li><i class="bi bi-envelope-fill text-primary me-2"></i> contacto@rivascomunicaciones.com</li>
                        <li><i class="bi bi-clock-fill text-primary me-2"></i> Lunes a Sábado: 8:00 AM - 8:00 PM</li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 mt-5 d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary" style="border-top: 1px solid var(--rc-border-dark);">
                <p class="mb-2 mb-md-0">&copy; {{ date('Y') }} Rivas Comunicaciones. Todos los derechos reservados.</p>
                <div class="d-flex gap-3">
                    <span class="text-light">Red de Alta Velocidad</span>
                    <span>•</span>
                    <span class="text-light">Planes desde $300/mes</span>
                    <span>•</span>
                    <span class="text-light">Soporte Técnico Local</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
