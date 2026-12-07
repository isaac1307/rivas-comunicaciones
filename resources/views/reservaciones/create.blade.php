@extends('layouts.app')

@section('title', 'Solicitar Instalación de Fibra Óptica - Rivas Comunicaciones')

@push('styles')
<style>
    .plan-choice-label {
        cursor: pointer;
        display: block;
        margin-bottom: 0;
    }

    .plan-choice-card {
        border: 2px solid #D5DEE9;
        border-radius: 14px;
        padding: 1.35rem;
        background: var(--rivas-white);
        transition: border-color 200ms ease, transform 220ms cubic-bezier(0.16, 1, 0.3, 1), box-shadow 220ms ease, background-color 200ms ease;
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .plan-choice-card:hover {
        border-color: #9FB5D0;
        transform: translateY(-2px);
        box-shadow: 0 12px 26px -18px rgba(4, 27, 58, 0.25);
    }

    .plan-radio:checked + .plan-choice-card {
        border-color: var(--rivas-navy);
        background-color: #F4F8FD;
        box-shadow: 0 0 0 2px rgba(8, 48, 96, 0.14), 0 14px 28px -18px rgba(4, 27, 58, 0.28);
    }

    .plan-radio:checked + .plan-choice-card .plan-check-icon {
        background-color: var(--rivas-lime);
        color: #041B3A;
        border-color: var(--rivas-lime);
    }

    .plan-radio {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .plan-check-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2px solid #C5D2E1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        color: transparent;
        transition: all 180ms ease;
    }

    .step-badge {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: var(--rivas-navy);
        color: var(--rivas-lime);
        font-family: var(--rivas-font-display);
        font-weight: 800;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<section class="rivas-page-banner">
    <div class="container">
        <span class="rivas-page-banner-eyebrow">Contratación en Línea</span>
        <h1>Solicitar instalación de fibra óptica</h1>
        <p>
            Elige tu paquete y dinos dónde necesitas el servicio. Te generaremos tu folio al instante para agendar la visita técnica.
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
        <div class="col-lg-10 col-xl-9">
            <div class="rivas-card p-4 p-md-5">
                <form action="{{ route('reservaciones.store') }}" method="POST" id="formReservacion">
                    @csrf

                    <!-- PASO 1 -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="step-badge">1</span>
                            <h2 class="h5 fw-bold mb-0">Selecciona tu paquete</h2>
                        </div>
                        <p class="rivas-text-secondary mb-3">Todos incluyen velocidad simétrica, módem WiFi doble banda y 0 plazos forzosos.</p>

                        <div class="row g-3">
                            @foreach ($planes as $plan)
                                @php
                                    $isSelected = (string) old('plan_id', $planSeleccionadoId) === (string) $plan->id || ($loop->first && !old('plan_id') && !$planSeleccionadoId);
                                @endphp
                                <div class="col-md-4">
                                    <label class="plan-choice-label h-100" for="plan_{{ $plan->id }}">
                                        <input type="radio"
                                               name="plan_id"
                                               id="plan_{{ $plan->id }}"
                                               value="{{ $plan->id }}"
                                               class="plan-radio"
                                               {{ $isSelected ? 'checked' : '' }}>
                                        <div class="plan-choice-card">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <span class="fw-bold" style="color: var(--rivas-ink);">{{ $plan->nombre }}</span>
                                                <span class="plan-check-icon">
                                                    <i class="bi bi-check-lg"></i>
                                                </span>
                                            </div>

                                            <div class="my-2">
                                                <div class="d-flex align-items-baseline gap-1">
                                                    <span class="fw-bold" style="font-family: var(--rivas-font-display); font-size: 2.15rem; line-height: 1; color: var(--rivas-navy); font-variant-numeric: tabular-nums;">{{ $plan->velocidad_descarga }}</span>
                                                    <span class="fw-bold small" style="color: var(--rivas-muted);">Mbps</span>
                                                </div>
                                                <small class="fw-semibold" style="color: var(--rivas-lime-dark);">Simétricos</small>
                                            </div>

                                            <div class="pt-2 mt-auto" style="border-top: 1px solid #E3EAF3;">
                                                <div class="d-flex align-items-baseline gap-1">
                                                    <span class="fs-5 fw-bold" style="color: var(--rivas-ink);">${{ number_format($plan->precio_mensual, 0) }}</span>
                                                    <span class="rivas-text-secondary" style="font-size: 0.82rem;">/ mes</span>
                                                </div>
                                                <small style="font-size: 0.75rem; color: var(--rivas-muted);">IVA incluido</small>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('plan_id')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- PASO 2 -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="step-badge">2</span>
                            <h2 class="h5 fw-bold mb-0">Datos del titular</h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre_solicitante" class="form-label">Nombre completo *</label>
                                <input type="text" class="form-control @error('nombre_solicitante') is-invalid @enderror" id="nombre_solicitante" name="nombre_solicitante" value="{{ old('nombre_solicitante') }}" placeholder="Ej. Carlos Mendoza López" required>
                                @error('nombre_solicitante')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label">Teléfono / WhatsApp *</label>
                                <input type="tel" class="form-control @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. 954 000 0000" required>
                                <div class="form-text small">Te contactaremos para confirmar la visita técnica.</div>
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="correo_electronico" class="form-label">Correo electrónico (opcional)</label>
                                <input type="email" class="form-control @error('correo_electronico') is-invalid @enderror" id="correo_electronico" name="correo_electronico" value="{{ old('correo_electronico') }}" placeholder="carlos@ejemplo.com">
                                @error('correo_electronico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- PASO 3 -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="step-badge">3</span>
                            <h2 class="h5 fw-bold mb-0">Ubicación y fecha de visita</h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="comunidad" class="form-label">Comunidad o localidad *</label>
                                <select class="form-select" id="comunidad" name="comunidad" required onchange="actualizarDireccionCompleta()">
                                    <option value="" disabled {{ old('comunidad') ? '' : 'selected' }}>Selecciona tu comunidad</option>
                                    <option value="Pinotepa Nacional" {{ old('comunidad') == 'Pinotepa Nacional' ? 'selected' : '' }}>Pinotepa Nacional</option>
                                    <option value="La Cruz Pinotepa Nacional" {{ old('comunidad') == 'La Cruz Pinotepa Nacional' ? 'selected' : '' }}>La Cruz Pinotepa Nacional</option>
                                    <option value="El Carrizo Pinotepa" {{ old('comunidad') == 'El Carrizo Pinotepa' ? 'selected' : '' }}>El Carrizo Pinotepa</option>
                                    <option value="Piedra Blanca" {{ old('comunidad') == 'Piedra Blanca' ? 'selected' : '' }}>Piedra Blanca</option>
                                    <option value="Cerro de la Esperanza (El Chivo)" {{ old('comunidad') == 'Cerro de la Esperanza (El Chivo)' ? 'selected' : '' }}>Cerro de la Esperanza (El Chivo)</option>
                                    <option value="Pocitos" {{ old('comunidad') == 'Pocitos' ? 'selected' : '' }}>Pocitos</option>
                                    <option value="Collantes" {{ old('comunidad') == 'Collantes' ? 'selected' : '' }}>Collantes</option>
                                    <option value="La Boquilla" {{ old('comunidad') == 'La Boquilla' ? 'selected' : '' }}>La Boquilla</option>
                                    <option value="Morelos" {{ old('comunidad') == 'Morelos' ? 'selected' : '' }}>Morelos</option>
                                    <option value="San Juan Colorado" {{ old('comunidad') == 'San Juan Colorado' ? 'selected' : '' }}>San Juan Colorado</option>
                                    <option value="Otra localidad cercana" {{ old('comunidad') == 'Otra localidad cercana' ? 'selected' : '' }}>Otra localidad cercana</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="fecha_solicitada" class="form-label">Fecha preferida de visita</label>
                                <input type="date" class="form-control @error('fecha_solicitada') is-invalid @enderror" id="fecha_solicitada" name="fecha_solicitada" value="{{ old('fecha_solicitada', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d') }}">
                                @error('fecha_solicitada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="calle_numero" class="form-label">Calle, número y referencias *</label>
                                <input type="text" class="form-control @error('direccion') is-invalid @enderror" id="calle_numero" name="calle_numero" value="{{ old('calle_numero', old('direccion')) }}" placeholder="Ej. Calle Principal #14, frente a la tienda de abarrotes, portón café" required oninput="actualizarDireccionCompleta()">
                                <input type="hidden" id="direccion" name="direccion" value="{{ old('direccion') }}">
                                @error('direccion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="observaciones" class="form-label">Observaciones adicionales (opcional)</label>
                                <textarea class="form-control @error('observaciones') is-invalid @enderror" id="observaciones" name="observaciones" rows="2" placeholder="Horario en el que te encuentras en casa o indicaciones para el técnico...">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <input type="hidden" name="tipo_servicio" value="instalacion_nueva">
                        </div>
                    </div>

                    <div class="pt-4" style="border-top: 1px solid #E3EAF3;">
                        <button type="submit" class="btn btn-brand-lime btn-pill btn-lg w-100">
                            Solicitar instalación y generar folio <i class="bi bi-arrow-right"></i>
                        </button>
                        <p class="text-center rivas-text-secondary mt-3 mb-0" style="font-size: 0.84rem;">
                            <i class="bi bi-shield-check me-1" style="color: var(--rivas-lime-dark);"></i>
                            Sin cargos por adelantado. Pagas hasta que tu servicio quede instalado y funcionando.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function actualizarDireccionCompleta() {
        var com = document.getElementById('comunidad') ? document.getElementById('comunidad').value : '';
        var calle = document.getElementById('calle_numero') ? document.getElementById('calle_numero').value : '';
        var dirHidden = document.getElementById('direccion');
        if (dirHidden) {
            if (com && calle) {
                dirHidden.value = com + ', ' + calle;
            } else if (calle) {
                dirHidden.value = calle;
            } else {
                dirHidden.value = com;
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        actualizarDireccionCompleta();
        var form = document.getElementById('formReservacion');
        if (form) {
            form.addEventListener('submit', function() {
                actualizarDireccionCompleta();
            });
        }
    });
</script>
@endpush
