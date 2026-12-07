@extends('layouts.app')

@section('title', 'Internet de Fibra Óptica en Pinotepa Nacional - Rivas Comunicaciones')

@push('styles')
<style>
    /* =========================================================
       HERO FULL-SCREEN CON NAVBAR TRANSPARENTE Y CORTE ORGÁNICO
       ========================================================= */
    .rivas-hero {
        position: relative;
        min-height: 640px;
        height: 90vh;
        max-height: 820px;
        background-color: #041B3A;
        color: var(--rivas-white);
        overflow: hidden;
        display: flex;
        align-items: center;
    }

    .rivas-slides {
        position: absolute;
        inset: 0;
        z-index: 1;
    }

    .rivas-slide {
        position: absolute;
        inset: 0;
        opacity: 0;
        z-index: 1;
        transition: opacity 1100ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
        will-change: opacity;
    }

    .rivas-slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        display: block;
        transform: scale(1.045);
        transition: transform 6500ms ease-out;
        will-change: transform;
    }

    .rivas-slide.is-active {
        opacity: 1;
        z-index: 2;
    }

    .rivas-slide.is-active img,
    .rivas-slide.is-leaving img {
        transform: scale(1);
    }

    .rivas-slide.is-leaving {
        opacity: 0;
        z-index: 2;
    }

    /* Degradado azul marino solo a la izquierda: la foto a la derecha brilla limpia */
    .rivas-hero-scrim {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(95deg, rgba(4, 27, 58, 0.96) 0%, rgba(4, 27, 58, 0.88) 36%, rgba(4, 27, 58, 0.42) 60%, rgba(4, 27, 58, 0.05) 84%, rgba(4, 27, 58, 0) 100%),
            linear-gradient(180deg, rgba(4, 27, 58, 0.45) 0%, rgba(4, 27, 58, 0) 24%, rgba(4, 27, 58, 0.28) 100%);
        z-index: 3;
        pointer-events: none;
    }

    .rivas-hero-inner {
        position: relative;
        z-index: 4;
        width: 100%;
        padding: 6.5rem 0 5.5rem;
    }

    .rivas-hero-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: rgba(255, 255, 255, 0.86);
        margin-bottom: 1.15rem;
    }

    .rivas-hero-eyebrow::before {
        content: '';
        width: 34px;
        height: 2px;
        background-color: var(--rivas-lime);
        border-radius: 2px;
    }

    .rivas-hero-title {
        font-family: var(--rivas-font-display);
        font-size: clamp(2.55rem, 5vw, 4.35rem);
        font-weight: 800;
        line-height: 1.04;
        letter-spacing: -0.03em;
        color: var(--rivas-white);
        max-width: 650px;
    }

    .rivas-hero-title .accent {
        color: var(--rivas-lime);
    }

    .rivas-hero-lead {
        color: rgba(232, 241, 250, 0.9);
        font-size: 1.125rem;
        line-height: 1.6;
        max-width: 480px;
    }

    /* Botones pill del hero */
    .btn-hero-lime {
        background-color: var(--rivas-lime) !important;
        border: 1px solid var(--rivas-lime) !important;
        color: #041B3A !important;
        border-radius: 999px !important;
        padding: 0.8rem 1.85rem !important;
        font-weight: 700 !important;
        box-shadow: 0 12px 28px -8px rgba(132, 198, 12, 0.55);
    }

    .btn-hero-lime:hover,
    .btn-hero-lime:focus-visible {
        background-color: #93D818 !important;
        border-color: #93D818 !important;
        color: #041B3A !important;
        box-shadow: 0 14px 32px -6px rgba(132, 198, 12, 0.65);
        transform: translateY(-1px);
    }

    .btn-hero-outline {
        background-color: rgba(4, 27, 58, 0.25) !important;
        border: 1px solid rgba(255, 255, 255, 0.52) !important;
        color: var(--rivas-white) !important;
        border-radius: 999px !important;
        padding: 0.8rem 1.85rem !important;
        font-weight: 600 !important;
    }

    .btn-hero-outline:hover,
    .btn-hero-outline:focus-visible {
        background-color: var(--rivas-white) !important;
        border-color: var(--rivas-white) !important;
        color: #041B3A !important;
    }

    /* Flechas laterales centradas verticalmente */
    .rivas-hero-side-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        z-index: 5;
        width: 42px;
        height: 42px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.32);
        background: rgba(4, 27, 58, 0.38);
        color: var(--rivas-white);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: background-color 180ms ease, border-color 180ms ease, color 180ms ease;
        cursor: pointer;
    }

    .rivas-hero-side-btn.prev { left: 1.5rem; }
    .rivas-hero-side-btn.next { right: 1.5rem; }

    .rivas-hero-side-btn:hover {
        background-color: var(--rivas-lime);
        border-color: var(--rivas-lime);
        color: #041B3A;
    }

    /* Puntitos centrados abajo */
    .rivas-hero-dots {
        position: absolute;
        left: 50%;
        bottom: 3.1rem;
        transform: translateX(-50%);
        z-index: 5;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .rivas-hero-dots button {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        border: 0;
        padding: 0;
        background-color: rgba(255, 255, 255, 0.42);
        transition: background-color 200ms ease, transform 200ms ease;
        cursor: pointer;
    }

    .rivas-hero-dots button.is-active {
        background-color: var(--rivas-lime);
        transform: scale(1.2);
    }

    /* Corte diagonal / curva orgánica en la base del hero */
    .rivas-hero-wave {
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        z-index: 4;
        line-height: 0;
        pointer-events: none;
    }

    .rivas-hero-wave svg {
        display: block;
        width: 100%;
        height: 46px;
    }

    /* =========================================================
       BARRA INTERACTIVA DE ACCESO RÁPIDO (COBERTURA / FOLIO / SOPORTE)
       ========================================================= */
    .rivas-dock-section {
        background-color: var(--rivas-bg);
        padding: 0.75rem 0 2.75rem;
    }

    .rivas-section-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: var(--rivas-navy);
        margin-bottom: 0.55rem;
    }

    .rivas-section-eyebrow::before {
        content: '';
        width: 22px;
        height: 2.5px;
        background-color: var(--rivas-lime);
        border-radius: 2px;
    }

    .rivas-dock {
        background-color: var(--rivas-white);
        border: 1px solid #D5DEE9;
        border-top: 3px solid var(--rivas-navy);
        border-radius: 16px;
        box-shadow: 0 22px 50px -28px rgba(4, 27, 58, 0.28);
        overflow: hidden;
    }

    .rivas-dock-tabs {
        display: flex;
        border-bottom: 1px solid #E5ECF4;
        background-color: #FAFBFD;
        overflow-x: auto;
        scrollbar-width: none;
    }

    .rivas-dock-tabs::-webkit-scrollbar {
        display: none;
    }

    .rivas-dock-tab {
        position: relative;
        flex: 1 1 0;
        min-width: 170px;
        border: 0;
        background: transparent;
        padding: 1.05rem 1.5rem;
        font-family: var(--rivas-font-display);
        font-size: 0.92rem;
        font-weight: 700;
        color: #5A6B80;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        cursor: pointer;
        transition: color 180ms ease, background-color 180ms ease;
    }

    .rivas-dock-tab + .rivas-dock-tab {
        border-left: 1px solid #E5ECF4;
    }

    .rivas-dock-tab:hover {
        color: var(--rivas-navy);
        background-color: #F3F6FA;
    }

    .rivas-dock-tab.is-active {
        color: var(--rivas-navy);
        background-color: var(--rivas-white);
    }

    .rivas-dock-tab.is-active::after {
        content: '';
        position: absolute;
        left: 0;
        right: 0;
        bottom: -1px;
        height: 3px;
        background-color: var(--rivas-lime);
    }

    .rivas-dock-tab small {
        font-family: var(--rivas-font);
        font-size: 0.76rem;
        font-weight: 500;
        color: #8293A8;
    }

    .rivas-dock-body {
        padding: 1.75rem 2rem;
    }

    .rivas-dock-pane {
        display: none;
    }

    .rivas-dock-pane.is-active {
        display: block;
    }

    .rivas-dock-input {
        height: 50px;
        border: 1.5px solid #CFD9E6;
        border-radius: 10px;
        padding: 0 1rem;
        font-size: 0.96rem;
        color: var(--rivas-ink);
        background-color: var(--rivas-white);
        transition: border-color 180ms ease, box-shadow 180ms ease;
    }

    .rivas-dock-input:focus {
        border-color: var(--rivas-navy);
        box-shadow: 0 0 0 3px rgba(8, 48, 96, 0.12);
        outline: 0;
    }

    .rivas-dock-btn {
        height: 50px;
        border-radius: 999px !important;
        padding: 0 1.75rem !important;
        font-weight: 700 !important;
        white-space: nowrap;
    }

    .rivas-cov-result {
        display: none;
        margin-top: 1.15rem;
        padding: 0.95rem 1.2rem;
        border-radius: 10px;
        background-color: #F3F8EC;
        border: 1px solid #CFE5A8;
        color: #1F3A06;
        font-size: 0.92rem;
    }

    .rivas-cov-result.is-visible {
        display: flex;
    }

    .rivas-cov-result.is-other {
        background-color: #F3F6FB;
        border-color: #CBD7E8;
        color: var(--rivas-navy);
    }

    @media (max-width: 767.98px) {
        .rivas-dock-body {
            padding: 1.25rem;
        }
        .rivas-dock-tab {
            padding: 0.9rem 1rem;
            font-size: 0.85rem;
        }
        .rivas-dock-tab small {
            display: none;
        }
    }

    /* =========================================================
       PLANES DE INTERNET — LIMPIO, MODERNO Y CON ANIMACIÓN FLUIDA
       ========================================================= */
    .rivas-section-planes {
        background-color: var(--rivas-bg);
        padding: 2.5rem 0 5rem;
    }

    .rivas-scroll-item {
        opacity: 0;
        transform: translateY(26px);
        transition:
            opacity 650ms cubic-bezier(0.16, 1, 0.3, 1),
            transform 650ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .rivas-scroll-item.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .plan-box {
        position: relative;
        background-color: var(--rivas-white);
        border: 1px solid #DFE7F1;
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
        border-color: #B8C8DC;
        box-shadow: 0 24px 48px -24px rgba(4, 27, 58, 0.24);
    }

    .plan-box.is-featured {
        background: linear-gradient(160deg, #0B3A73 0%, #051E3D 100%);
        border-color: #134480;
        color: var(--rivas-white);
        box-shadow: 0 28px 54px -22px rgba(4, 27, 58, 0.5);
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
        box-shadow: 0 34px 64px -22px rgba(4, 27, 58, 0.62);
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

    /* Barra animada de capacidad de fibra */
    .plan-meter {
        height: 5px;
        border-radius: 999px;
        background-color: #E7EDF5;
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
        border-top: 1px solid #E6ECF4;
        border-bottom: 1px solid #E6ECF4;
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

    /* Tarjetas de promociones */
    .promo-card {
        background-color: var(--rivas-white);
        border: 1px solid #DFE7F1;
        border-radius: 16px;
        padding: 1.75rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition:
            transform 280ms cubic-bezier(0.16, 1, 0.3, 1),
            box-shadow 280ms cubic-bezier(0.16, 1, 0.3, 1),
            border-color 200ms ease;
    }

    .promo-card:hover {
        transform: translateY(-4px);
        border-color: #B8C8DC;
        box-shadow: 0 20px 40px -22px rgba(4, 27, 58, 0.2);
    }

    .promo-date-pill {
        display: inline-block;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.25rem 0.65rem;
        border-radius: 999px;
        background-color: #EEF6E0;
        color: #3D6200;
        white-space: nowrap;
    }

    @media (prefers-reduced-motion: reduce) {
        .rivas-scroll-item {
            opacity: 1;
            transform: none;
            transition: none;
        }
        .plan-meter-fill {
            width: var(--meter-pct, 60%);
            transition: none;
        }
    }

    /* =========================================================
       POR QUÉ RIVAS — GRILLA TIPOGRÁFICA LIMPIA
       ========================================================= */
    .rivas-pillars {
        background-color: var(--rivas-bg-soft);
        border-top: 1px solid var(--rivas-border);
        border-bottom: 1px solid var(--rivas-border);
        padding: 4.75rem 0;
    }

    .pillar-item {
        position: relative;
        padding-top: 1.5rem;
        border-top: 2px solid #E2E8F0;
        height: 100%;
        transition: border-color 220ms ease;
    }

    .pillar-item::before {
        content: '';
        position: absolute;
        top: -2px;
        left: 0;
        width: 36px;
        height: 2px;
        background-color: var(--rivas-lime);
        transition: width 300ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .pillar-item:hover::before {
        width: 100%;
    }

    .pillar-num {
        font-family: var(--rivas-font-display);
        font-size: 0.9rem;
        font-weight: 800;
        color: var(--rivas-navy);
        margin-bottom: 0.7rem;
        display: block;
        letter-spacing: 0.04em;
    }

    /* =========================================================
       TRABAJO EN CAMPO Y COBERTURA
       ========================================================= */
    .rivas-field-section {
        background-color: var(--rivas-bg);
        padding: 4.75rem 0 5rem;
    }

    .field-figure {
        margin: 0;
    }

    .field-figure-img {
        border-radius: 14px;
        overflow: hidden;
        aspect-ratio: 16 / 10;
        background-color: var(--rivas-navy-deep);
        border: 1px solid #DCE5F0;
        box-shadow: 0 14px 32px -22px rgba(4, 27, 58, 0.25);
    }

    .field-figure-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
        transition: transform 600ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .field-figure:hover .field-figure-img img {
        transform: scale(1.045);
    }

    .field-figure figcaption {
        margin-top: 0.75rem;
        font-size: 0.875rem;
        color: var(--rivas-muted);
    }

    .coverage-panel {
        background-color: var(--rivas-white);
        border: 1px solid #DCE5F0;
        border-radius: 18px;
        padding: 2.5rem;
        box-shadow: 0 18px 40px -28px rgba(4, 27, 58, 0.22);
    }

    .coverage-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.65rem 1.75rem;
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .coverage-grid li {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.45rem 0;
        border-bottom: 1px solid #EEF2F7;
        font-size: 0.94rem;
        font-weight: 500;
        color: var(--rivas-ink);
    }

    .coverage-grid li i {
        color: var(--rivas-lime-dark);
        font-size: 0.9rem;
        flex-shrink: 0;
    }

    .coverage-cta-col {
        border-left: 1px solid #E6ECF4;
        padding-left: 2.25rem;
    }

    @media (max-width: 991.98px) {
        .coverage-panel {
            padding: 1.75rem;
        }
        .coverage-cta-col {
            border-left: 0;
            border-top: 1px solid #E6ECF4;
            padding-left: 0;
            padding-top: 1.75rem;
        }
    }

    @media (max-width: 575.98px) {
        .coverage-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 991.98px) {
        .rivas-hero {
            height: auto;
            min-height: 580px;
            max-height: none;
        }
        .rivas-hero-scrim {
            background: linear-gradient(180deg, rgba(4, 27, 58, 0.72) 0%, rgba(4, 27, 58, 0.86) 60%, rgba(4, 27, 58, 0.94) 100%);
        }
        .rivas-hero-inner {
            padding: 6.25rem 0 5.5rem;
        }
        .rivas-hero-side-btn {
            display: none;
        }
        .rivas-hero-wave svg {
            height: 28px;
        }
        .rivas-section-planes,
        .rivas-pillars,
        .rivas-field-section {
            padding: 3.25rem 0;
        }
        .coverage-band {
            padding: 1.75rem;
        }
    }
</style>
@endpush

@section('content')
<!-- =========================================================
     HERO SLIDER FULL-BLEED
     ========================================================= -->
<section class="rivas-hero" id="rivasHero">
    <div class="rivas-slides" id="rivasHeroSlides">
        <div class="rivas-slide is-active">
            <img src="/img/trabajos/hero-5-antena-enlace.webp" alt="Antena de enlace instalada en comunidad de la Costa Chica">
        </div>
        <div class="rivas-slide">
            <img src="/img/trabajos/hero-3-cobertura-comunidades.webp" alt="Vista panorámica de cobertura en la Costa Chica">
        </div>
        <div class="rivas-slide">
            <img src="/img/trabajos/hero-2-torre-telecomunicaciones.webp" alt="Técnico en torre de telecomunicaciones Rivas" style="object-position: center 20%;">
        </div>
    </div>

    <div class="rivas-hero-scrim"></div>

    <div class="rivas-hero-inner">
        <div class="container">
            <div style="max-width: 640px;">
                <span class="rivas-hero-eyebrow">Fibra Óptica Rivas</span>

                <h1 class="rivas-hero-title mb-3">
                    Internet de<br>verdadera <span class="accent">velocidad</span>
                </h1>

                <p class="rivas-hero-lead mb-4">
                    Conéctate sin límites, navega, trabaja y disfruta sin interrupciones en Pinotepa Nacional y la Costa Chica.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-hero-lime">
                        Contratar ahora <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="#planes" class="btn btn-hero-outline">
                        Ver planes
                    </a>
                </div>
            </div>
        </div>
    </div>

    <button type="button" class="rivas-hero-side-btn prev" id="heroPrevBtn" aria-label="Foto anterior">
        <i class="bi bi-chevron-left"></i>
    </button>
    <button type="button" class="rivas-hero-side-btn next" id="heroNextBtn" aria-label="Foto siguiente">
        <i class="bi bi-chevron-right"></i>
    </button>

    <div class="rivas-hero-dots" id="heroSlideDots">
        <button type="button" class="is-active" data-index="0" aria-label="Foto 1"></button>
        <button type="button" data-index="1" aria-label="Foto 2"></button>
        <button type="button" data-index="2" aria-label="Foto 3"></button>
    </div>

    <div class="rivas-hero-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 54" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,18 C360,20 960,54 1220,38 C1320,32 1385,12 1440,0 L1440,54 L0,54 Z" fill="#EAEEF4"/>
        </svg>
    </div>
</section>

<!-- =========================================================
     BARRA INTERACTIVA: COBERTURA, RASTREO DE FOLIO Y SOPORTE
     ========================================================= -->
<section class="rivas-dock-section">
    <div class="container">
        <div class="rivas-dock">
            <div class="rivas-dock-tabs" role="tablist">
                <button type="button" class="rivas-dock-tab is-active" data-dock-target="paneCobertura" role="tab" aria-selected="true">
                    <span>Verifica tu cobertura</span>
                    <small>10 localidades</small>
                </button>
                <button type="button" class="rivas-dock-tab" data-dock-target="paneSolicitud" role="tab" aria-selected="false">
                    <span>Rastrear instalación</span>
                    <small>Folio RES-</small>
                </button>
                <button type="button" class="rivas-dock-tab" data-dock-target="paneSoporte" role="tab" aria-selected="false">
                    <span>Seguimiento de falla</span>
                    <small>Folio TKT-</small>
                </button>
            </div>

            <div class="rivas-dock-body">
                <!-- Tab 1: Verificar cobertura -->
                <div id="paneCobertura" class="rivas-dock-pane is-active">
                    <div class="row align-items-end g-3">
                        <div class="col-lg-5">
                            <label for="dockLocalidad" class="form-label mb-1">Selecciona tu localidad</label>
                            <select id="dockLocalidad" class="form-select rivas-dock-input">
                                <option value="">Elige tu comunidad...</option>
                                <option value="Pinotepa Nacional">Pinotepa Nacional</option>
                                <option value="La Cruz">La Cruz</option>
                                <option value="El Carrizo">El Carrizo</option>
                                <option value="Piedra Blanca">Piedra Blanca</option>
                                <option value="Cerro de la Esperanza (El Chivo)">Cerro de la Esperanza (El Chivo)</option>
                                <option value="Pocitos">Pocitos</option>
                                <option value="Collantes">Collantes</option>
                                <option value="La Boquilla">La Boquilla</option>
                                <option value="Morelos">Morelos</option>
                                <option value="San Juan Colorado">San Juan Colorado</option>
                                <option value="otra">Otra localidad cercana</option>
                            </select>
                        </div>
                        <div class="col-lg-7 d-flex flex-wrap align-items-center justify-content-lg-between gap-3">
                            <span class="rivas-text-secondary">
                                Instalación en 24 a 48 horas con técnicos propios en la región.
                            </span>
                            <button type="button" id="dockCheckBtn" class="btn btn-brand-primary rivas-dock-btn">
                                Revisar disponibilidad
                            </button>
                        </div>
                    </div>

                    <div id="dockCovResult" class="rivas-cov-result flex-wrap align-items-center justify-content-between gap-3">
                        <span id="dockCovText" class="fw-medium"></span>
                        <a id="dockCovAction" href="{{ route('reservaciones.create') }}" class="btn btn-sm btn-brand-lime px-3" style="border-radius: 999px; min-height: 36px;">
                            Solicitar instalación
                        </a>
                    </div>
                </div>

                <!-- Tab 2: Rastrear solicitud RES- -->
                <div id="paneSolicitud" class="rivas-dock-pane">
                    <form class="row align-items-end g-3" onsubmit="event.preventDefault(); const f = document.getElementById('heroFolio').value.trim().toUpperCase(); if(f.startsWith('TKT-')) { window.location.href='/soporte/ticket/'+f; } else if(f) { window.location.href='/reservaciones/'+f; }">
                        <div class="col-lg-6">
                            <label for="heroFolio" class="form-label mb-1">Número de folio de instalación</label>
                            <input type="text" id="heroFolio" class="form-control rivas-dock-input" placeholder="Ej. RES-20261011-XXXX" required>
                        </div>
                        <div class="col-lg-6 d-flex flex-wrap align-items-center justify-content-lg-between gap-3">
                            <span class="rivas-text-secondary">Consulta la fecha asignada y el estado de tu instalación.</span>
                            <button type="submit" class="btn btn-brand-primary rivas-dock-btn">
                                Consultar folio
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Tab 3: Seguimiento de ticket TKT- -->
                <div id="paneSoporte" class="rivas-dock-pane">
                    <form class="row align-items-end g-3" onsubmit="event.preventDefault(); const t = document.getElementById('heroTicket').value.trim().toUpperCase(); if(t.startsWith('RES-')) { window.location.href='/reservaciones/'+t; } else if(t) { window.location.href='/soporte/ticket/'+t; }">
                        <div class="col-lg-6">
                            <label for="heroTicket" class="form-label mb-1">Número de reporte técnico</label>
                            <input type="text" id="heroTicket" class="form-control rivas-dock-input" placeholder="Ej. TKT-20261011-XXXX" required>
                        </div>
                        <div class="col-lg-6 d-flex flex-wrap align-items-center justify-content-lg-between gap-3">
                            <a href="{{ route('tickets.create') }}" class="text-decoration-none fw-semibold" style="color: var(--rivas-navy); font-size: 0.9rem;">
                                ¿Aún no tienes folio? Reportar una falla
                            </a>
                            <button type="submit" class="btn btn-brand-primary rivas-dock-btn">
                                Ver reporte
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     PLANES DE INTERNET
     ========================================================= -->
<section id="planes" class="rivas-section-planes">
    <div class="container">
        <div class="row align-items-end mb-4 mb-lg-5 g-3">
            <div class="col-lg-7">
                <span class="rivas-section-eyebrow">Paquetes Simétricos</span>
                <h2 class="rivas-h2 mb-2">Planes de internet para casa y negocio</h2>
                <p class="text-slate mb-0">
                    Precios finales en pesos mexicanos con IVA incluido. Sin contratos forzosos ni letras chiquitas.
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="{{ route('planes.index') }}" class="btn btn-outline-primary btn-sm px-4" style="border-radius: 999px;">
                    Comparar todos los planes
                </a>
            </div>
        </div>

        @php
            $maxVelocidad = max(1, (int) ($planesDestacados->max('velocidad_descarga') ?? 30));
        @endphp

        <div class="row g-4 align-items-stretch">
            @forelse ($planesDestacados as $index => $plan)
                @php
                    $is10 = $plan->velocidad_descarga == 10;
                    $is20 = $plan->velocidad_descarga == 20;
                    $isFeatured = !$is10 && !$is20;
                    $precioEntero = fmod((float) $plan->precio_mensual, 1.0) == 0.0
                        ? number_format($plan->precio_mensual, 0)
                        : number_format($plan->precio_mensual, 2);
                    $meterPct = max(28, min(100, (int) round(($plan->velocidad_descarga / $maxVelocidad) * 100)));
                @endphp
                <div class="col-lg-4 col-md-6 rivas-scroll-item" style="transition-delay: {{ $index * 90 }}ms;">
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
                            {{ $plan->descripcion ?: 'Fibra óptica simétrica estable para casa o negocio.' }}
                        </p>

                        <div class="plan-price-wrap">
                            <div class="d-flex align-items-baseline gap-1">
                                <span class="plan-price">${{ $precioEntero }}</span>
                                <span style="font-size: 0.9rem; color: {{ $isFeatured ? '#B8CCE2' : 'var(--rivas-muted)' }};">/ mes</span>
                            </div>
                            <div style="font-size: 0.8rem; margin-top: 0.25rem; color: {{ $isFeatured ? '#93B0D0' : '#7A8B9E' }};">
                                IVA incluido · Sin plazo forzoso
                            </div>
                        </div>

                        <ul class="plan-list flex-grow-1">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>{{ $plan->velocidad_descarga }} Mbps bajada y {{ $plan->velocidad_carga }} Mbps subida</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Módem WiFi doble banda instalado y listo</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Datos ilimitados sin reducción de velocidad</span>
                            </li>
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Soporte técnico directo en tu comunidad</span>
                            </li>
                        </ul>

                        <a href="{{ route('reservaciones.create', ['plan_id' => $plan->id]) }}"
                           class="btn {{ $isFeatured ? 'btn-brand-lime' : 'btn-brand-primary' }} btn-plan-pill w-100 mt-auto">
                            Contratar {{ $plan->nombre }} <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="rivas-surface p-5 text-center">
                        <h3 class="rivas-h3 mb-2">Catálogo en actualización</h3>
                        <p class="rivas-text-secondary mb-0">Escríbenos al 954 124 4399 para conocer los planes disponibles en tu zona.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- =========================================================
     PROMOCIONES VIGENTES (SI EXISTEN)
     ========================================================= -->
@if ($promociones->isNotEmpty())
<section class="py-5" style="background-color: var(--rivas-bg-soft); border-top: 1px solid var(--rivas-border);">
    <div class="container py-2">
        <div class="row align-items-end mb-4 g-3">
            <div class="col-lg-8">
                <span class="rivas-section-eyebrow">Beneficios del Mes</span>
                <h2 class="rivas-h2 mb-1">Promociones vigentes</h2>
                <p class="text-slate mb-0">Descuentos y beneficios activos este mes.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('promociones.index') }}" class="btn btn-outline-primary btn-sm px-4" style="border-radius: 999px;">
                    Ver todas
                </a>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($promociones as $pIndex => $promo)
                <div class="col-md-4 rivas-scroll-item" style="transition-delay: {{ $pIndex * 90 }}ms;">
                    <div class="promo-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                            <h3 class="h5 fw-bold mb-0">{{ $promo->titulo }}</h3>
                            <span class="promo-date-pill">
                                Hasta {{ $promo->fecha_vencimiento->format('d/m/Y') }}
                            </span>
                        </div>
                        <p class="rivas-text-secondary mb-3">{{ $promo->descripcion }}</p>
                        @if ($promo->planes->isNotEmpty())
                            <div class="mb-4 rivas-text-secondary" style="font-size: 0.85rem;">
                                <strong class="text-dark">Aplica en:</strong>
                                {{ $promo->planes->pluck('nombre')->join(', ') }}
                            </div>
                        @endif
                        <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary btn-plan-pill w-100 mt-auto">
                            Aprovechar promoción <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- =========================================================
     CÓMO TRABAJAMOS — 4 PUNTOS CONCRETOS
     ========================================================= -->
<section class="rivas-pillars">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-7">
                <span class="rivas-section-eyebrow">Por qué elegir Rivas</span>
                <h2 class="rivas-h2 mb-2">Red propia, técnicos de aquí mismo.</h2>
                <p class="text-slate mb-0">
                    Nosotros tendemos la fibra, instalamos el equipo en tu domicilio y te atendemos directamente cuando necesitas soporte.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3 rivas-scroll-item" style="transition-delay: 0ms;">
                <div class="pillar-item">
                    <span class="pillar-num">01</span>
                    <h3 class="h5 fw-bold mb-2">Velocidad simétrica</h3>
                    <p class="rivas-text-secondary mb-0">
                        Misma velocidad de subida y bajada para videollamadas, clases, cámaras y trabajo desde casa.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 rivas-scroll-item" style="transition-delay: 80ms;">
                <div class="pillar-item">
                    <span class="pillar-num">02</span>
                    <h3 class="h5 fw-bold mb-2">Estable en lluvias</h3>
                    <p class="rivas-text-secondary mb-0">
                        La fibra óptica reduce cortes e interferencias durante tormentas eléctricas en la costa.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 rivas-scroll-item" style="transition-delay: 160ms;">
                <div class="pillar-item">
                    <span class="pillar-num">03</span>
                    <h3 class="h5 fw-bold mb-2">Módem incluido</h3>
                    <p class="rivas-text-secondary mb-0">
                        Equipo WiFi doble banda (2.4 y 5 GHz) instalado, configurado y probado en tu casa.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 rivas-scroll-item" style="transition-delay: 240ms;">
                <div class="pillar-item">
                    <span class="pillar-num">04</span>
                    <h3 class="h5 fw-bold mb-2">Atención directa</h3>
                    <p class="rivas-text-secondary mb-0">
                        Llámanos o escríbenos al 954 124 4399. Sin conmutadores ni esperas eternas.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- =========================================================
     TRABAJO EN CAMPO Y COBERTURA REGIONAL
     ========================================================= -->
<section class="rivas-field-section">
    <div class="container">
        <div class="row align-items-end mb-4 mb-lg-5 g-3">
            <div class="col-lg-7">
                <span class="rivas-section-eyebrow">Cobertura Regional</span>
                <h2 class="rivas-h2 mb-2">Nuestro trabajo en la región</h2>
                <p class="text-slate mb-0">
                    Instalaciones, cajas NAP y enlaces en operación en Pinotepa Nacional y comunidades vecinas.
                </p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="{{ route('cobertura') }}" class="btn btn-outline-primary btn-sm px-4" style="border-radius: 999px;">
                    Ver cobertura completa
                </a>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4 rivas-scroll-item" style="transition-delay: 0ms;">
                <figure class="field-figure">
                    <div class="field-figure-img">
                        <img src="/img/trabajos/hero-4-caja-nap-fibra.webp" alt="Caja NAP y conectores de fibra óptica" style="object-position: center 35%;">
                    </div>
                    <figcaption>Caja NAP y conectores de fibra óptica instalados en campo.</figcaption>
                </figure>
            </div>
            <div class="col-md-4 rivas-scroll-item" style="transition-delay: 90ms;">
                <figure class="field-figure">
                    <div class="field-figure-img">
                        <img src="/img/trabajos/galeria-2-cobertura-regional.webp" alt="Cobertura regional en comunidades">
                    </div>
                    <figcaption>Despliegue de red en comunidades de la Costa Chica.</figcaption>
                </figure>
            </div>
            <div class="col-md-4 rivas-scroll-item" style="transition-delay: 180ms;">
                <figure class="field-figure">
                    <div class="field-figure-img">
                        <img src="/img/trabajos/galeria-3-enlaces-antenas.webp" alt="Antena de enlace instalada en azotea">
                    </div>
                    <figcaption>Enlaces y antenas instalados por nuestras cuadrillas.</figcaption>
                </figure>
            </div>
        </div>

        <div class="coverage-panel rivas-scroll-item">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h3 class="h4 fw-bold mb-1" style="color: var(--rivas-ink);">Zonas con servicio activo</h3>
                    <p class="rivas-text-secondary mb-4">
                        Red en operación con cuadrillas locales para instalación y soporte en la región.
                    </p>
                    <ul class="coverage-grid">
                        <li><i class="bi bi-geo-alt-fill"></i><span>Pinotepa Nacional</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>San Juan Colorado</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>La Cruz</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>Collantes</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>El Carrizo</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>La Boquilla</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>Piedra Blanca</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>Morelos</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>Cerro de la Esperanza (El Chivo)</span></li>
                        <li><i class="bi bi-geo-alt-fill"></i><span>Pocitos</span></li>
                    </ul>
                </div>
                <div class="col-lg-5">
                    <div class="coverage-cta-col">
                        <h4 class="h5 fw-bold mb-2" style="color: var(--rivas-ink);">¿Quieres confirmar tu calle o comunidad?</h4>
                        <p class="rivas-text-secondary mb-4">
                            Mándanos tu ubicación por WhatsApp o agenda tu solicitud y nuestro equipo valida cobertura el mismo día.
                        </p>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary btn-plan-pill w-100">
                                Solicitar instalación <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="https://wa.me/529541244399?text=Hola,%20quisiera%20consultar%20cobertura%20en%20mi%20comunidad."
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-outline-primary btn-plan-pill w-100">
                                <i class="bi bi-whatsapp" style="color: #16A34A;"></i> Preguntar por WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    (function () {
        var container = document.getElementById('rivasHeroSlides');
        if (!container) return;

        var slides = Array.prototype.slice.call(container.querySelectorAll('.rivas-slide'));
        var dots = Array.prototype.slice.call(document.querySelectorAll('#heroSlideDots button'));
        var prevBtn = document.getElementById('heroPrevBtn');
        var nextBtn = document.getElementById('heroNextBtn');

        var current = 0;
        var total = slides.length;
        var intervalMs = 5500;
        var timer = null;

        function goTo(nextIdx) {
            nextIdx = (nextIdx + total) % total;
            if (nextIdx === current) return;

            var prevSlide = slides[current];
            var nextSlide = slides[nextIdx];

            prevSlide.classList.remove('is-active');
            prevSlide.classList.add('is-leaving');
            setTimeout(function () {
                prevSlide.classList.remove('is-leaving');
            }, 1150);

            nextSlide.classList.remove('is-leaving');
            void nextSlide.offsetWidth;
            nextSlide.classList.add('is-active');

            current = nextIdx;

            dots.forEach(function (dot, i) {
                dot.classList.remove('is-active');
                if (i === current) {
                    void dot.offsetWidth;
                    dot.classList.add('is-active');
                }
            });

            restartTimer();
        }

        function restartTimer() {
            if (timer) clearInterval(timer);
            timer = setInterval(function () {
                goTo(current + 1);
            }, intervalMs);
        }

        if (prevBtn) prevBtn.addEventListener('click', function () { goTo(current - 1); });
        if (nextBtn) nextBtn.addEventListener('click', function () { goTo(current + 1); });

        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var idx = parseInt(dot.getAttribute('data-index'), 10);
                if (!isNaN(idx)) goTo(idx);
            });
        });

        restartTimer();
    })();

    (function () {
        var tabs = Array.prototype.slice.call(document.querySelectorAll('.rivas-dock-tab'));
        var panes = Array.prototype.slice.call(document.querySelectorAll('.rivas-dock-pane'));

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                var targetId = tab.getAttribute('data-dock-target');
                tabs.forEach(function (t) {
                    var active = t === tab;
                    t.classList.toggle('is-active', active);
                    t.setAttribute('aria-selected', active ? 'true' : 'false');
                });
                panes.forEach(function (p) {
                    p.classList.toggle('is-active', p.id === targetId);
                });
            });
        });

        var select = document.getElementById('dockLocalidad');
        var btn = document.getElementById('dockCheckBtn');
        var result = document.getElementById('dockCovResult');
        var text = document.getElementById('dockCovText');
        var action = document.getElementById('dockCovAction');

        function checkCoverage() {
            if (!select || !result || !text || !action) return;
            var val = select.value;
            if (!val) {
                select.focus();
                return;
            }
            if (val === 'otra') {
                result.classList.add('is-visible', 'is-other');
                text.textContent = 'Revisamos tu dirección exacta en minutos por WhatsApp (954 124 4399).';
                action.textContent = 'Consultar por WhatsApp';
                action.href = 'https://wa.me/529541244399?text=Hola,%20quisiera%20saber%20si%20tienen%20cobertura%20en%20mi%20localidad.';
                action.setAttribute('target', '_blank');
                action.setAttribute('rel', 'noopener noreferrer');
            } else {
                result.classList.remove('is-other');
                result.classList.add('is-visible');
                text.textContent = 'Sí tenemos cobertura activa en ' + val + '. Instalación disponible en 24 a 48 horas.';
                action.textContent = 'Contratar en ' + val;
                action.href = "{{ route('reservaciones.create') }}";
                action.removeAttribute('target');
                action.removeAttribute('rel');
            }
        }

        if (btn) btn.addEventListener('click', checkCoverage);
        if (select) select.addEventListener('change', function () {
            if (select.value) checkCoverage();
        });
    })();

    (function () {
        var items = Array.prototype.slice.call(document.querySelectorAll('.rivas-scroll-item'));
        if (!items.length) return;

        if (!('IntersectionObserver' in window)) {
            items.forEach(function (el) { el.classList.add('is-visible'); });
            return;
        }

        var obs = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.14 });

        items.forEach(function (el) { obs.observe(el); });
    })();
</script>
@endpush
@endsection
