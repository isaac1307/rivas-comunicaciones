@extends('layouts.app')

@section('title', 'Reportar una Falla - Soporte Técnico')

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Soporte Técnico Local</span>
        <h1>Reportar una falla o generar ticket</h1>
        <p>
            Registra tu reporte con tu teléfono de contrato y recibe un folio de seguimiento para atención directa de nuestro equipo.
        </p>
    </div>
    <div class="rivas-page-banner-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 42" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,14 C360,16 960,42 1220,30 C1320,25 1385,10 1440,0 L1440,42 L0,42 Z" fill="#EAEEF4"/>
        </svg>
    </div>
</section>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="rivas-card p-4 p-md-5">
                <form action="{{ route('tickets.store') }}" method="POST">
                    @csrf

                    <h2 class="h5 fw-bold mb-3" style="color: var(--rivas-navy);">1. Identificación del cliente</h2>
                    <div class="mb-4">
                        <label for="telefono" class="form-label">Teléfono registrado en tu contrato *</label>
                        <input type="tel" class="form-control @error('telefono') is-invalid @enderror"
                               id="telefono" name="telefono" value="{{ old('telefono') }}"
                               placeholder="Ej. 954 000 0000 (10 dígitos)" required>
                        @error('telefono')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Validamos tu número registrado para asociar el reporte a tu servicio.</div>
                    </div>

                    <h2 class="h5 fw-bold mb-3 pt-2" style="color: var(--rivas-navy);">2. Detalle del reporte</h2>
                    <div class="row g-3 mb-4">
                        <div class="col-12">
                            <label for="categoria" class="form-label">Categoría *</label>
                            <select class="form-select @error('categoria') is-invalid @enderror" id="categoria" name="categoria" required>
                                <option value="falla_servicio" {{ old('categoria') === 'falla_servicio' ? 'selected' : '' }}>Falla de servicio (sin internet / intermitencia)</option>
                                <option value="soporte_tecnico" {{ old('categoria') === 'soporte_tecnico' ? 'selected' : '' }}>Soporte técnico (configuración de WiFi, contraseña, etc.)</option>
                                <option value="consulta" {{ old('categoria') === 'consulta' ? 'selected' : '' }}>Consulta general o pagos</option>
                                <option value="cambio_plan" {{ old('categoria') === 'cambio_plan' ? 'selected' : '' }}>Cambio o aumento de plan</option>
                                <option value="cancelacion" {{ old('categoria') === 'cancelacion' ? 'selected' : '' }}>Aclaración o cancelación</option>
                            </select>
                            @error('categoria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="descripcion" class="form-label">Descripción del problema *</label>
                            <textarea class="form-control @error('descripcion') is-invalid @enderror" id="descripcion" name="descripcion" rows="5" placeholder="Cuéntanos desde cuándo ocurre la falla y qué luces ves en tu módem (roja, verde, parpadeando)..." required>{{ old('descripcion') }}</textarea>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-3" style="border-top: 1px solid #E3EAF3;">
                        <button type="submit" class="btn btn-brand-primary btn-pill btn-lg w-100">
                            Registrar reporte de soporte <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
