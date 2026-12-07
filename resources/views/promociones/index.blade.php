@extends('layouts.app')

@section('title', 'Promociones Vigentes')

@push('styles')
<style>
    .promo-page-card {
        background-color: var(--rivas-white);
        border: 1px solid #D5DEE9;
        border-radius: 18px;
        padding: 1.85rem;
        height: 100%;
        display: flex;
        flex-direction: column;
        transition:
            transform 280ms cubic-bezier(0.16, 1, 0.3, 1),
            box-shadow 280ms cubic-bezier(0.16, 1, 0.3, 1),
            border-color 200ms ease;
    }

    .promo-page-card:hover {
        transform: translateY(-5px);
        border-color: #A7BAD2;
        box-shadow: 0 22px 44px -24px rgba(4, 27, 58, 0.24);
    }

    .promo-vigencia {
        display: inline-block;
        font-size: 0.76rem;
        font-weight: 700;
        padding: 0.28rem 0.75rem;
        border-radius: 999px;
        background-color: #EEF6E0;
        color: #3D6200;
        white-space: nowrap;
    }

    .promo-plan-tag {
        display: inline-block;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        background-color: #EEF3F9;
        color: var(--rivas-navy);
    }
</style>
@endpush

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Ofertas Activas</span>
        <h1>Promociones y beneficios vigentes</h1>
        <p>
            Aprovecha los descuentos activos en instalación y mensualidades al contratar tu servicio con Rivas Comunicaciones.
        </p>
    </div>
    <div class="rivas-page-banner-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 42" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,14 C360,16 960,42 1220,30 C1320,25 1385,10 1440,0 L1440,42 L0,42 Z" fill="#EAEEF4"/>
        </svg>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        @forelse ($promociones as $index => $promo)
            <div class="col-lg-4 col-md-6 rivas-scroll-item" style="transition-delay: {{ $index * 80 }}ms;">
                <div class="promo-page-card">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <span class="promo-vigencia">
                            Hasta {{ $promo->fecha_vencimiento->format('d/m/Y') }}
                        </span>
                    </div>

                    <h2 class="h4 fw-bold mb-2">{{ $promo->titulo }}</h2>
                    <p class="rivas-text-secondary mb-4">{{ $promo->descripcion }}</p>

                    <div class="mb-4">
                        <span class="d-block mb-2" style="font-size: 0.82rem; font-weight: 600; color: var(--rivas-ink);">Planes participantes:</span>
                        @if ($promo->planes->isNotEmpty())
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($promo->planes as $p)
                                    <span class="promo-plan-tag">
                                        {{ $p->nombre }} · ${{ number_format($p->precio_mensual, 0) }}/mes
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <span class="promo-plan-tag">Aplica en todos los planes</span>
                        @endif
                    </div>

                    <div class="mt-auto pt-3" style="border-top: 1px solid #E6ECF4;">
                        <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary btn-plan-pill w-100">
                            Aprovechar promoción <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="rivas-card p-5 text-center">
                    <h3 class="rivas-h3 mb-2">Sin promociones activas por ahora</h3>
                    <p class="rivas-text-secondary mb-4">Puedes revisar nuestros paquetes vigentes desde $300 al mes sin plazos forzosos.</p>
                    <a href="{{ route('planes.index') }}" class="btn btn-brand-primary btn-pill">
                        Ver planes disponibles <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection
