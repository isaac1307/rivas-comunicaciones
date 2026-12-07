@extends('layouts.app')

@section('title', 'Contacto y Atención al Cliente')

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Atención Directa</span>
        <h1>Contacto y atención al cliente</h1>
        <p>
            ¿Tienes dudas sobre cobertura, planes o tu servicio actual? Escríbenos por este formulario o comunícate directo al 954 124 4399.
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
        <div class="col-lg-7 rivas-scroll-item">
            <div class="rivas-card p-4 p-md-5">
                <h2 class="h4 fw-bold mb-1">Envíanos un mensaje</h2>
                <p class="rivas-text-secondary mb-4">Te respondemos a la brevedad en horario de atención.</p>

                <form action="{{ route('contacto.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nombre" class="form-label">Nombre completo *</label>
                            <input type="text" class="form-control @error('nombre') is-invalid @enderror" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej. Juan Pérez" required>
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="correo_electronico" class="form-label">Correo electrónico *</label>
                            <input type="email" class="form-control @error('correo_electronico') is-invalid @enderror" id="correo_electronico" name="correo_electronico" value="{{ old('correo_electronico') }}" placeholder="ejemplo@correo.com" required>
                            @error('correo_electronico')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono / WhatsApp</label>
                            <input type="tel" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. 954 000 0000">
                            @error('telefono')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="asunto" class="form-label">Asunto *</label>
                            <input type="text" class="form-control @error('asunto') is-invalid @enderror" id="asunto" name="asunto" value="{{ old('asunto') }}" placeholder="Ej. Cobertura en mi calle" required>
                            @error('asunto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="mensaje" class="form-label">Mensaje *</label>
                            <textarea class="form-control @error('mensaje') is-invalid @enderror" id="mensaje" name="mensaje" rows="5" placeholder="Cuéntanos en qué te podemos ayudar..." required>{{ old('mensaje') }}</textarea>
                            @error('mensaje')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-brand-primary btn-pill btn-lg w-100">
                                Enviar mensaje <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5 d-flex flex-column gap-4 rivas-scroll-item" style="transition-delay: 90ms;">
            <div class="rivas-card p-4 p-md-4">
                <h3 class="h5 fw-bold mb-3">Oficina y líneas directas</h3>

                <div class="mb-3 pb-3" style="border-bottom: 1px solid #E6ECF4;">
                    <span class="d-block small fw-semibold mb-1" style="color: var(--rivas-navy);">Ubicación</span>
                    <p class="rivas-text-secondary mb-0">Pinotepa Nacional, Oaxaca, México.</p>
                </div>

                <div class="mb-3 pb-3" style="border-bottom: 1px solid #E6ECF4;">
                    <span class="d-block small fw-semibold mb-1" style="color: var(--rivas-navy);">Horario de atención</span>
                    <p class="rivas-text-secondary mb-1">Lunes a Sábado: 8:00 AM – 8:00 PM</p>
                    <p class="rivas-text-secondary mb-0">Domingos: Guardia técnica para emergencias</p>
                </div>

                <div>
                    <span class="d-block small fw-semibold mb-2" style="color: var(--rivas-navy);">Teléfono y WhatsApp</span>
                    <div class="d-flex flex-column gap-2">
                        <a href="tel:9541244399" class="text-decoration-none fw-bold fs-5" style="color: var(--rivas-ink);">
                            <i class="bi bi-telephone-fill me-2 text-primary"></i>954 124 4399
                        </a>
                        <a href="https://wa.me/529541244399?text=Hola%20Rivas%20Comunicaciones,%20tengo%20una%20consulta."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-outline-primary btn-pill btn-sm align-self-start">
                            <i class="bi bi-whatsapp" style="color: #16A34A;"></i> Escribir por WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="rivas-dark-panel p-4" style="border-left: 4px solid var(--rivas-lime);">
                <h3 class="h5 fw-bold text-white mb-2">¿Ya eres cliente y tienes una falla?</h3>
                <p class="mb-3" style="color: #C3D5E8; font-size: 0.9rem;">
                    Levanta un ticket técnico directamente para que tu reporte quede registrado con folio y prioridad.
                </p>
                <a href="{{ route('tickets.create') }}" class="btn btn-brand-lime btn-pill btn-sm">
                    Reportar una falla <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
