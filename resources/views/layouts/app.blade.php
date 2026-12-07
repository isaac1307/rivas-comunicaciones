<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Rivas Comunicaciones') | Internet en Pinotepa Nacional y Costa Chica</title>
    <link rel="icon" type="image/svg+xml" href="/img/logo.svg">

    <!-- Tipografía: Plus Jakarta Sans (títulos) + IBM Plex Sans (lectura y tarifas) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --rivas-font-display: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            --rivas-font: 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;

            /* Paleta de Marca RIVAS (alineada al logotipo oficial) */
            --rivas-navy: #083060;
            --rivas-navy-deep: #051E3D;
            --rivas-navy-hover: #0C3F7D;
            --rivas-navy-surface: #0D2E57;
            --rivas-navy-border: #194172;
            --rivas-lime: #84C60C;
            --rivas-lime-dark: #5A8B05;
            --rivas-ink: #0F1C2E;
            --rivas-muted: #4D5E73;
            --rivas-bg: #EAEEF4;
            --rivas-bg-soft: #F3F6FA;
            --rivas-white: #FFFFFF;
            --rivas-border: #D5DEE9;

            /* Alias de compatibilidad para vistas internas */
            --rivas-obsidian: var(--rivas-navy-deep);
            --rivas-midnight: var(--rivas-navy);
            --rivas-arctic: var(--rivas-bg);
            --rivas-blue: var(--rivas-navy);
            --rivas-blue-hover: var(--rivas-navy-hover);
            --rivas-cyan: var(--rivas-lime);
            --rivas-green: var(--rivas-lime);
            --rivas-slate: var(--rivas-muted);
            --rivas-dark-surface: var(--rivas-navy-border);
            --rc-primary: var(--rivas-navy);
            --rc-dark: var(--rivas-navy-deep);
            --rc-border: var(--rivas-border);
            --rc-bg: var(--rivas-bg);
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: var(--rivas-font);
            color: var(--rivas-ink);
            background-color: var(--rivas-bg);
            font-size: 1rem;
            line-height: 1.65;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Jerarquía Tipográfica */
        h1, .rivas-h1 {
            font-family: var(--rivas-font-display);
            font-size: clamp(2.15rem, 4.2vw, 3.65rem);
            font-weight: 800;
            line-height: 1.08;
            letter-spacing: -0.03em;
            color: var(--rivas-ink);
        }

        h2, .rivas-h2 {
            font-family: var(--rivas-font-display);
            font-size: clamp(1.65rem, 2.9vw, 2.5rem);
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -0.025em;
            color: var(--rivas-ink);
        }

        h3, .rivas-h3 {
            font-family: var(--rivas-font-display);
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.015em;
            color: var(--rivas-ink);
        }

        h4, h5, h6 {
            font-family: var(--rivas-font-display);
            font-weight: 700;
            color: var(--rivas-ink);
        }

        .rivas-text-secondary {
            font-size: 0.9rem;
            color: var(--rivas-muted);
        }

        .rivas-kicker {
            display: inline-block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--rivas-navy);
            letter-spacing: 0.02em;
        }

        .rivas-kicker-dark {
            display: inline-block;
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--rivas-lime);
            letter-spacing: 0.02em;
        }

        .main-content {
            flex: 1 0 auto;
        }

        /* =========================================================
           NAVEGACIÓN PRINCIPAL (TRANSPARENTE EN HOME, SÓLIDA AL SCROLL)
           ========================================================= */
        .site-navbar {
            background-color: var(--rivas-white);
            border-bottom: 1px solid var(--rivas-border);
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
            transition: background-color 240ms ease, box-shadow 240ms ease, border-color 240ms ease, padding 240ms ease;
        }

        .site-navbar .brand-logo-light {
            display: none;
        }

        .site-navbar .brand-logo-dark {
            display: inline-block;
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) {
            background: linear-gradient(180deg, rgba(4, 24, 51, 0.72) 0%, rgba(4, 24, 51, 0) 100%);
            border-bottom-color: transparent;
            padding-top: 1.15rem;
            padding-bottom: 1.15rem;
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .brand-logo-light {
            display: inline-block;
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .brand-logo-dark {
            display: none;
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .nav-link {
            color: rgba(255, 255, 255, 0.88);
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .nav-link:hover,
        .site-navbar.site-navbar-overlay:not(.is-scrolled) .nav-link.active {
            color: var(--rivas-white);
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .btn-nav-support {
            color: rgba(255, 255, 255, 0.92);
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .btn-nav-support:hover,
        .site-navbar.site-navbar-overlay:not(.is-scrolled) .btn-nav-support[aria-expanded="true"] {
            background-color: rgba(255, 255, 255, 0.12);
            color: var(--rivas-white);
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .nav-divider {
            background-color: rgba(255, 255, 255, 0.24);
        }

        .site-navbar.site-navbar-overlay:not(.is-scrolled) .navbar-toggler i {
            color: var(--rivas-white) !important;
        }

        .site-navbar.is-scrolled {
            background-color: rgba(255, 255, 255, 0.98);
            box-shadow: 0 6px 22px -10px rgba(5, 30, 61, 0.16);
            border-bottom-color: #D2DAE6;
            padding-top: 0.7rem;
            padding-bottom: 0.7rem;
        }

        .site-navbar .nav-link {
            color: #33455B;
            font-size: 0.9375rem;
            font-weight: 500;
            padding: 0.5rem 0.9rem;
            position: relative;
            transition: color 180ms ease;
        }

        .site-navbar .nav-link::after {
            content: '';
            position: absolute;
            left: 0.9rem;
            right: 0.9rem;
            bottom: 0.15rem;
            height: 2px;
            background-color: var(--rivas-lime);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 200ms ease;
        }

        .site-navbar .nav-link:hover {
            color: var(--rivas-navy);
        }

        .site-navbar .nav-link.active {
            color: var(--rivas-navy);
            font-weight: 600;
        }

        .site-navbar .nav-link.active::after {
            transform: scaleX(1);
        }

        .nav-divider {
            width: 1px;
            height: 22px;
            background-color: var(--rivas-border);
        }

        .btn-nav-support {
            min-height: 40px;
            padding: 0.4rem 0.8rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: #33455B;
            background-color: transparent;
            border: 1px solid transparent;
            border-radius: 999px;
        }

        .btn-nav-support:hover,
        .btn-nav-support:focus-visible,
        .btn-nav-support[aria-expanded="true"] {
            background-color: var(--rivas-bg);
            color: var(--rivas-navy);
        }

        .btn-nav-cta {
            min-height: 40px;
            padding: 0.45rem 1.35rem;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 700;
        }

        .site-navbar .dropdown-menu {
            border: 1px solid var(--rivas-border);
            border-radius: 10px;
            box-shadow: 0 14px 32px -8px rgba(5, 30, 61, 0.18);
            padding: 0.45rem;
            min-width: 220px;
        }

        .site-navbar .dropdown-item {
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--rivas-ink);
        }

        .site-navbar .dropdown-item:hover {
            background-color: var(--rivas-bg);
            color: var(--rivas-navy);
        }

        @media (max-width: 991.98px) {
            .site-navbar.site-navbar-overlay.menu-open:not(.is-scrolled) {
                background: var(--rivas-navy-deep);
                border-bottom: 1px solid var(--rivas-navy-border);
            }
            .site-navbar .nav-link::after {
                display: none;
            }
            .site-navbar .nav-link.active {
                background-color: var(--rivas-bg);
                border-radius: 6px;
            }
            .site-navbar.site-navbar-overlay:not(.is-scrolled) .nav-link.active {
                background-color: rgba(255, 255, 255, 0.12);
            }
            .nav-actions-mobile {
                border-top: 1px solid var(--rivas-border);
                margin-top: 0.75rem;
                padding-top: 0.9rem !important;
            }
            .site-navbar.site-navbar-overlay:not(.is-scrolled) .nav-actions-mobile {
                border-top-color: rgba(255, 255, 255, 0.14);
            }
        }

        /* =========================================================
           BOTONES
           ========================================================= */
        .btn {
            font-family: var(--rivas-font);
            font-weight: 600;
            font-size: 0.9375rem;
            min-height: 46px;
            padding: 0.6rem 1.35rem;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
        }

        .btn-sm {
            min-height: 40px;
            padding: 0.45rem 1.05rem;
            font-size: 0.875rem;
        }

        .btn-lg {
            min-height: 50px;
            padding: 0.75rem 1.65rem;
            font-size: 0.98rem;
        }

        .btn-primary,
        .btn-brand-primary {
            background-color: var(--rivas-navy) !important;
            border: 1px solid var(--rivas-navy) !important;
            color: var(--rivas-white) !important;
        }

        .btn-primary:hover,
        .btn-brand-primary:hover,
        .btn-primary:focus-visible,
        .btn-brand-primary:focus-visible {
            background-color: var(--rivas-navy-hover) !important;
            border-color: var(--rivas-navy-hover) !important;
            color: var(--rivas-white) !important;
            box-shadow: 0 0 0 3px rgba(8, 48, 96, 0.18) !important;
        }

        .btn-brand-lime {
            background-color: var(--rivas-lime) !important;
            border: 1px solid var(--rivas-lime) !important;
            color: var(--rivas-navy-deep) !important;
        }

        .btn-brand-lime:hover,
        .btn-brand-lime:focus-visible {
            background-color: #93D61A !important;
            border-color: #93D61A !important;
            color: var(--rivas-navy-deep) !important;
        }

        .btn-brand-outline-light {
            background-color: transparent !important;
            border: 1px solid rgba(255, 255, 255, 0.38) !important;
            color: var(--rivas-white) !important;
        }

        .btn-brand-outline-light:hover,
        .btn-brand-outline-light:focus-visible {
            background-color: var(--rivas-white) !important;
            border-color: var(--rivas-white) !important;
            color: var(--rivas-navy-deep) !important;
        }

        .btn-outline-primary {
            background-color: var(--rivas-white) !important;
            border: 1px solid var(--rivas-border) !important;
            color: var(--rivas-ink) !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus-visible {
            background-color: var(--rivas-bg) !important;
            border-color: var(--rivas-navy) !important;
            color: var(--rivas-navy) !important;
        }

        /* =========================================================
           ENCABEZADO DE PÁGINAS INTERNAS (UNIFICADO CON EL HOME)
           ========================================================= */
        .rivas-page-banner {
            position: relative;
            background:
                radial-gradient(circle at 88% 18%, rgba(132, 198, 12, 0.16) 0%, rgba(132, 198, 12, 0) 42%),
                linear-gradient(125deg, #041B3A 0%, #083060 62%, #0D427E 100%);
            color: var(--rivas-white);
            padding: 3.75rem 0 4.5rem;
            overflow: hidden;
        }

        .rivas-page-banner-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--rivas-lime);
            margin-bottom: 0.85rem;
        }

        .rivas-page-banner-eyebrow::before {
            content: '';
            width: 26px;
            height: 2px;
            background-color: var(--rivas-lime);
            border-radius: 2px;
        }

        .rivas-page-banner h1 {
            color: var(--rivas-white);
            font-size: clamp(2rem, 3.8vw, 3.15rem);
            margin-bottom: 0.85rem;
        }

        .rivas-page-banner p {
            color: #C9DAEC;
            font-size: 1.05rem;
            max-width: 640px;
            margin-bottom: 0;
        }

        .rivas-page-banner-wave {
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            line-height: 0;
            pointer-events: none;
        }

        .rivas-page-banner-wave svg {
            display: block;
            width: 100%;
            height: 34px;
        }

        /* Superficies y tarjetas limpias */
        .rivas-surface,
        .rivas-card {
            background-color: var(--rivas-white);
            border: 1px solid var(--rivas-border);
            border-radius: 16px;
            box-shadow: 0 14px 34px -24px rgba(4, 27, 58, 0.22);
        }

        .rivas-dark-panel {
            background: linear-gradient(155deg, #0A376E 0%, #051E3D 100%);
            border: 1px solid var(--rivas-navy-border);
            border-radius: 16px;
            color: var(--rivas-white);
        }

        .rivas-page-header-dark {
            background: linear-gradient(125deg, #041B3A 0%, #083060 65%, #0D427E 100%);
            border-bottom: 1px solid var(--rivas-navy-border);
            padding: 3.75rem 0 3.25rem;
        }

        .rivas-page-header-light {
            background-color: var(--rivas-white);
            border-bottom: 1px solid var(--rivas-border);
            padding: 3.25rem 0 2.75rem;
        }

        .btn-pill {
            border-radius: 999px !important;
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
            font-weight: 700 !important;
        }

        .btn-pill i {
            transition: transform 200ms ease;
        }

        .btn-pill:hover i.bi-arrow-right {
            transform: translateX(4px);
        }

        /* Animación de entrada al hacer scroll (reutilizable en todo el sitio) */
        .rivas-scroll-item {
            opacity: 0;
            transform: translateY(22px);
            transition:
                opacity 620ms cubic-bezier(0.16, 1, 0.3, 1),
                transform 620ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .rivas-scroll-item.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .rivas-scroll-item {
                opacity: 1;
                transform: none;
                transition: none;
            }
        }

        /* =========================================================
           TARJETAS DE PLANES COMPARTIDAS (HOME + /PLANES)
           ========================================================= */
        .plan-box {
            position: relative;
            background-color: var(--rivas-white);
            border: 1px solid #D5DEE9;
            border-radius: 18px;
            padding: 2.15rem 2rem;
            height: 100%;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition:
                transform 320ms cubic-bezier(0.16, 1, 0.3, 1),
                box-shadow 320ms cubic-bezier(0.16, 1, 0.3, 1),
                border-color 220ms ease;
        }

        .plan-box:hover {
            transform: translateY(-6px);
            border-color: #A7BAD2;
            box-shadow: 0 24px 48px -24px rgba(4, 27, 58, 0.26);
        }

        .plan-box.is-featured {
            background: linear-gradient(160deg, #0B3A73 0%, #051E3D 100%);
            border-color: #134480;
            color: var(--rivas-white);
            box-shadow: 0 28px 54px -22px rgba(4, 27, 58, 0.52);
        }

        .plan-box.is-featured::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--rivas-lime) 0%, #B7F047 100%);
        }

        .plan-box.is-featured:hover {
            transform: translateY(-8px);
            border-color: rgba(132, 198, 12, 0.55);
            box-shadow: 0 34px 64px -22px rgba(4, 27, 58, 0.64);
        }

        .plan-name-label {
            font-family: var(--rivas-font-display);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--rivas-navy);
        }

        .plan-box.is-featured .plan-name-label {
            color: #D5E4F5;
        }

        .plan-tag {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            background-color: var(--rivas-lime);
            color: #041B3A;
        }

        .plan-speed-row {
            display: flex;
            align-items: baseline;
            gap: 0.35rem;
            margin-top: 0.65rem;
        }

        .plan-speed {
            font-family: var(--rivas-font-display);
            font-size: 3rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.04em;
            color: var(--rivas-ink);
            font-variant-numeric: tabular-nums;
        }

        .plan-box.is-featured .plan-speed {
            color: var(--rivas-white);
        }

        .plan-speed-unit {
            font-family: var(--rivas-font-display);
            font-size: 1rem;
            font-weight: 700;
            color: var(--rivas-muted);
        }

        .plan-box.is-featured .plan-speed-unit {
            color: var(--rivas-lime);
        }

        .plan-meter {
            height: 5px;
            border-radius: 999px;
            background-color: #E3EAF3;
            overflow: hidden;
            margin: 1rem 0 1.15rem;
        }

        .plan-box.is-featured .plan-meter {
            background-color: rgba(255, 255, 255, 0.14);
        }

        .plan-meter-fill {
            height: 100%;
            width: 0;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--rivas-navy) 0%, #1C5CA8 100%);
            transition: width 950ms cubic-bezier(0.16, 1, 0.3, 1);
        }

        .plan-box.is-featured .plan-meter-fill {
            background: linear-gradient(90deg, var(--rivas-lime) 0%, #B4EE44 100%);
        }

        .rivas-scroll-item.is-visible .plan-meter-fill {
            width: var(--meter-pct, 60%);
        }

        .plan-price-wrap {
            padding: 1.25rem 0;
            margin: 1.15rem 0 1.35rem;
            border-top: 1px solid #E3EAF3;
            border-bottom: 1px solid #E3EAF3;
        }

        .plan-box.is-featured .plan-price-wrap {
            border-color: rgba(255, 255, 255, 0.14);
        }

        .plan-price {
            font-family: var(--rivas-font-display);
            font-size: 2.35rem;
            font-weight: 800;
            line-height: 1;
            letter-spacing: -0.03em;
            color: var(--rivas-navy);
            font-variant-numeric: tabular-nums;
        }

        .plan-box.is-featured .plan-price {
            color: var(--rivas-white);
        }

        .plan-list {
            list-style: none;
            padding: 0;
            margin: 0 0 1.85rem;
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
            font-size: 0.91rem;
            color: #46576B;
        }

        .plan-box.is-featured .plan-list {
            color: #D2E1F2;
        }

        .plan-list li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .plan-list li i {
            color: var(--rivas-lime-dark);
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .plan-box.is-featured .plan-list li i {
            color: var(--rivas-lime);
        }

        .btn-plan-pill {
            border-radius: 999px !important;
            min-height: 48px;
            font-weight: 700 !important;
        }

        .btn-plan-pill i {
            transition: transform 200ms ease;
        }

        .plan-box:hover .btn-plan-pill i {
            transform: translateX(4px);
        }

        /* =========================================================
           FORMULARIOS
           ========================================================= */
        .form-control,
        .form-select {
            min-height: 46px;
            border: 1px solid var(--rivas-border);
            border-radius: 6px;
            color: var(--rivas-ink);
            font-size: 0.95rem;
            padding: 0.6rem 0.9rem;
            background-color: var(--rivas-white);
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }

        textarea.form-control {
            min-height: 120px;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--rivas-navy);
            box-shadow: 0 0 0 3px rgba(8, 48, 96, 0.14);
        }

        .input-group-text {
            border: 1px solid var(--rivas-border);
            border-radius: 6px;
            background-color: var(--rivas-bg);
            color: var(--rivas-muted);
        }

        .form-label {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--rivas-ink);
        }

        /* Utilidades de color de marca */
        .text-primary { color: var(--rivas-navy) !important; }
        .bg-primary { background-color: var(--rivas-navy) !important; }
        .bg-primary-subtle { background-color: #EBF1F8 !important; color: var(--rivas-navy) !important; }
        .border-primary { border-color: var(--rivas-navy) !important; }
        .text-slate { color: var(--rivas-muted) !important; }

        /* Compatibilidad tarjetas de planes (páginas internas) */
        .rivas-plan-card {
            background-color: var(--rivas-white);
            border: 1px solid var(--rivas-border);
            border-radius: 8px;
            transition: border-color 180ms ease, box-shadow 180ms ease;
        }

        .rivas-plan-card:hover {
            border-color: #B9C6D8;
        }

        .rivas-plan-card.rivas-plan-featured {
            border: 2px solid var(--rivas-navy);
            box-shadow: 0 12px 28px -14px rgba(8, 48, 96, 0.22);
        }

        /* Acceso directo WhatsApp */
        .whatsapp-float {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 1040;
            background-color: #16A34A;
            color: var(--rivas-white);
            border-radius: 999px;
            height: 48px;
            padding: 0 18px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 8px 22px -6px rgba(5, 30, 61, 0.35);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.875rem;
            transition: background-color 180ms ease, transform 180ms ease;
        }

        .whatsapp-float i {
            font-size: 1.15rem;
            line-height: 1;
        }

        .whatsapp-float:hover {
            color: var(--rivas-white);
            background-color: #15803D;
            transform: translateY(-1px);
        }

        /* =========================================================
           FOOTER — AZUL MARINO PROFUNDO (#051E3D)
           ========================================================= */
        footer.site-footer {
            background-color: var(--rivas-navy-deep);
            color: #A8B9CE;
            border-top: 3px solid var(--rivas-lime);
            margin-top: auto;
            flex-shrink: 0;
        }

        footer.site-footer a {
            color: #D5E0EE;
            text-decoration: none;
            transition: color 180ms ease;
        }

        footer.site-footer a:hover {
            color: var(--rivas-white);
        }

        footer.site-footer .footer-heading {
            font-family: var(--rivas-font-display);
            color: var(--rivas-white);
            font-size: 0.875rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        footer.site-footer .footer-bottom {
            border-top: 1px solid var(--rivas-navy-border);
            color: #7E96B5;
            font-size: 0.84rem;
        }

        footer.site-footer .footer-bottom a {
            color: #93A9C5;
        }

        footer.site-footer .footer-bottom a:hover {
            color: var(--rivas-white);
        }

        @media (max-width: 767.98px) {
            .rivas-page-header-dark,
            .rivas-page-header-light {
                padding: 2.5rem 0 2rem;
            }
            .whatsapp-float {
                width: 48px;
                padding: 0;
                justify-content: center;
            }
        }
    </style>
    @include('partials.motion')
    @stack('styles')
</head>
<body>

    <nav id="siteNavbar" class="navbar navbar-expand-lg site-navbar {{ request()->routeIs('home') ? 'site-navbar-overlay fixed-top' : 'sticky-top' }}">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center py-0" href="{{ route('home') }}">
                <img src="/img/logo.svg" alt="Rivas Comunicaciones" height="42" class="brand-logo-dark">
                <img src="/img/logo-white.svg" alt="Rivas Comunicaciones" height="42" class="brand-logo-light">
            </a>

            <button class="navbar-toggler border-0 shadow-none p-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Abrir menú">
                <i class="bi bi-list fs-2" style="color: var(--rivas-navy);"></i>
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

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 nav-actions-mobile">
                    <div class="dropdown">
                        <button class="btn btn-nav-support dropdown-toggle w-100 w-lg-auto justify-content-between justify-content-lg-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span>Soporte</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('tickets.create') }}">
                                    <i class="bi bi-wrench-adjustable me-2 text-primary"></i>Reportar una falla
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item py-2 fw-semibold" href="tel:9541244399">
                                    <i class="bi bi-telephone me-2 text-primary"></i>954 124 4399
                                </a>
                            </li>
                        </ul>
                    </div>

                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-lime btn-nav-cta">
                        Contratar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    @if (session('success') || session('error') || $errors->any())
        <div class="container mt-3">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-2" role="alert" style="background-color: #F0FDF4; color: #166534; border-left: 4px solid var(--rivas-lime) !important;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-check-circle me-2 fs-5"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-2" role="alert" style="background-color: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626 !important;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle me-2 fs-5"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-2" role="alert" style="background-color: #FEF2F2; color: #991B1B; border-left: 4px solid #DC2626 !important;">
                    <div class="d-flex align-items-start">
                        <i class="bi bi-exclamation-circle me-2 fs-5 mt-1"></i>
                        <div>
                            <strong>Revisa los siguientes datos:</strong>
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

    <main class="main-content">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <a href="https://wa.me/529541244399?text=Hola%20Rivas%20Comunicaciones,%20me%20gustar%C3%ADa%20consultar%20cobertura%20en%20mi%20comunidad."
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Escribir por WhatsApp">
        <i class="bi bi-whatsapp"></i>
        <span class="d-none d-md-inline">WhatsApp</span>
    </a>

    <footer class="site-footer">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('home') }}" class="d-inline-block mb-3">
                        <img src="/img/logo-white.svg" alt="Rivas Comunicaciones" height="40" class="d-block">
                    </a>
                    <p class="mb-0" style="color: #A8B9CE; max-width: 330px; font-size: 0.92rem; line-height: 1.7;">
                        Internet de fibra óptica para hogares y negocios en Pinotepa Nacional, San Juan Colorado, Collantes, El Carrizo, Piedra Blanca y comunidades vecinas.
                    </p>
                </div>

                <div class="col-lg-2 col-md-6 col-6">
                    <div class="footer-heading">Servicio</div>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 0.9rem;">
                        <li><a href="{{ route('planes.index') }}">Planes y tarifas</a></li>
                        <li><a href="{{ route('promociones.index') }}">Promociones</a></li>
                        <li><a href="{{ route('cobertura') }}">Cobertura</a></li>
                        <li><a href="{{ route('reservaciones.create') }}">Solicitar instalación</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6 col-6">
                    <div class="footer-heading">Atención</div>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 0.9rem;">
                        <li><a href="{{ route('tickets.create') }}">Reportar una falla</a></li>
                        <li><a href="{{ route('nosotros') }}">Nosotros</a></li>
                        <li><a href="{{ route('contacto') }}">Contacto</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <div class="footer-heading">Contacto directo</div>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0" style="font-size: 0.9rem; color: #A8B9CE;">
                        <li>Pinotepa Nacional, Oaxaca</li>
                        <li>
                            <a href="tel:9541244399">Tel. 954 124 4399</a>
                        </li>
                        <li>
                            <a href="https://wa.me/529541244399" target="_blank" rel="noopener noreferrer">WhatsApp: 954 124 4399</a>
                        </li>
                        <li style="color: #87A0BE;">Lun a Sáb · 8:00 a 20:00</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom py-3">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
                <span>&copy; {{ date('Y') }} Rivas Comunicaciones. Pinotepa Nacional, Oaxaca.</span>
                <a href="{{ route('admin.login') }}">Acceso administrativo</a>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script>
        (function () {
            var nav = document.getElementById('siteNavbar');
            var collapse = document.getElementById('navbarMain');
            if (!nav) return;
            var onScroll = function () {
                nav.classList.toggle('is-scrolled', window.scrollY > 24);
            };
            window.addEventListener('scroll', onScroll, { passive: true });
            onScroll();

            if (collapse) {
                collapse.addEventListener('show.bs.collapse', function () {
                    nav.classList.add('menu-open');
                });
                collapse.addEventListener('hidden.bs.collapse', function () {
                    nav.classList.remove('menu-open');
                });
            }

            var scrollItems = Array.prototype.slice.call(document.querySelectorAll('.rivas-scroll-item'));
            if (scrollItems.length) {
                if (!('IntersectionObserver' in window)) {
                    scrollItems.forEach(function (el) { el.classList.add('is-visible'); });
                } else {
                    var obs = new IntersectionObserver(function (entries) {
                        entries.forEach(function (entry) {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                obs.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });
                    scrollItems.forEach(function (el) { obs.observe(el); });
                }
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>
