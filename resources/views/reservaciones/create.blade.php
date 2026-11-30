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
        border: 2px solid var(--rc-border);
        border-radius: 1rem;
        padding: 1.25rem;
        background: #ffffff;
        transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .plan-choice-card:hover {
        border-color: #93c5fd;
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }
    .plan-radio:checked + .plan-choice-card {
        border-color: var(--rc-primary);
        background-color: #f8faff;
        box-shadow: 0 0 0 1px var(--rc-primary), 0 10px 25px rgba(37, 99, 235, 0.12);
    }
    .plan-radio:checked + .plan-choice-card .plan-check-icon {
        background-color: var(--rc-primary);
        color: #ffffff;
        border-color: var(--rc-primary);
    }
    .plan-radio {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .plan-check-icon {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        border: 2px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.75rem;
        color: transparent;
        transition: all 0.2s ease;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- Encabezado de la Página -->
            <div class="text-center mb-5">
                <h1 class="display-6 fw-extrabold text-dark tracking-tight mb-2">Solicitar Instalación de Fibra Óptica</h1>
                <p class="text-secondary mx-auto mb-0" style="max-width: 640px; font-size: 1.05rem;">
                    Elige tu plan y dinos dónde deseas la conexión. Generaremos tu folio único para programar la visita técnica a tu domicilio.
                </p>
            </div>

            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white" style="border: 1px solid var(--rc-border) !important;">
                <form action="{{ route('reservaciones.store') }}" method="POST" id="formReservacion">
                    @csrf

                    <!-- PASO 1: Selección Visual de Planes -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle fw-bold" style="width: 28px; height: 28px; font-size: 0.85rem;">1</span>
                            <h5 class="fw-bold text-dark mb-0">Selecciona tu Paquete de Internet</h5>
                        </div>
                        <p class="text-muted small mb-3">Todos nuestros paquetes incluyen internet 1:1 simétrico, módem WiFi Doble Banda y 0 contratos forzosos.</p>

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
                                                <h6 class="fw-bold text-dark mb-0">{{ $plan->nombre }}</h6>
                                                <span class="plan-check-icon">
                                                    <i class="bi bi-check-lg"></i>
                                                </span>
                                            </div>
                                            
                                            <div class="my-2">
                                                <div class="d-flex align-items-baseline">
                                                    <span class="display-6 fw-extrabold text-primary" style="font-variant-numeric: tabular-nums;">{{ $plan->velocidad_descarga }}</span>
                                                    <span class="fw-bold text-dark ms-1">Mbps</span>
                                                </div>
                                                <small class="text-success fw-semibold">
                                                    <i class="bi bi-arrow-down-up me-1"></i> Simétricos
                                                </small>
                                            </div>

                                            <div class="pt-2 border-top mt-auto">
                                                <div class="d-flex align-items-baseline">
                                                    <span class="fs-5 fw-bold text-dark">${{ number_format($plan->precio_mensual, 0) }}</span>
                                                    <span class="text-muted small ms-1">/ mes</span>
                                                </div>
                                                <small class="text-muted" style="font-size: 0.75rem;">IVA incluido</small>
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

                    <!-- PASO 2: Datos del Titular -->
                    <div class="mb-5">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle fw-bold" style="width: 28px; height: 28px; font-size: 0.85rem;">2</span>
                            <h5 class="fw-bold text-dark mb-0">Datos del Titular</h5>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="nombre_solicitante" class="form-label fw-semibold small text-dark">Nombre Completo *</label>
                                <input type="text" class="form-control py-2_5 @error('nombre_solicitante') is-invalid @enderror" id="nombre_solicitante" name="nombre_solicitante" value="{{ old('nombre_solicitante') }}" placeholder="Ej. Carlos Mendoza López" required>
                                @error('nombre_solicitante')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="telefono" class="form-label fw-semibold small text-dark">Teléfono Celular / WhatsApp *</label>
                                <input type="tel" class="form-control py-2_5 @error('telefono') is-invalid @enderror" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej. 9541234567" required>
                                <div class="form-text small">Te contactaremos por WhatsApp o llamada para confirmar la ruta.</div>
                                @error('telefono')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="correo_electronico" class="form-label fw-semibold small text-dark">Correo Electrónico (Opcional)</label>
                                <input type="email" class="form-control py-2_5 @error('correo_electronico') is-invalid @enderror" id="correo_electronico" name="correo_electronico" value="{{ old('correo_electronico') }}" placeholder="carlos@ejemplo.com">
                                @error('correo_electronico')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- PASO 3: Ubicación y Fecha de Instalación -->
                    <div class="mb-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle fw-bold" style="width: 28px; height: 28px; font-size: 0.85rem;">3</span>
                            <h5 class="fw-bold text-dark mb-0">Ubicación y Fecha de Visita</h5>
                        </div>

                        <div class="row g-3">
                            <!-- Selector de Comunidad -->
                            <div class="col-md-6">
                                <label for="comunidad" class="form-label fw-semibold small text-dark">Comunidad o Localidad *</label>
                                <select class="form-select py-2_5" id="comunidad" name="comunidad" required onchange="actualizarDireccionCompleta()">
                                    <option value="" disabled {{ old('comunidad') ? '' : 'selected' }}>-- Selecciona tu comunidad --</option>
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
                                <label for="fecha_solicitada" class="form-label fw-semibold small text-dark">Fecha Preferida para Visita</label>
                                <input type="date" class="form-control py-2_5 @error('fecha_solicitada') is-invalid @enderror" id="fecha_solicitada" name="fecha_solicitada" value="{{ old('fecha_solicitada', date('Y-m-d', strtotime('+1 day'))) }}" min="{{ date('Y-m-d') }}">
                                @error('fecha_solicitada')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="calle_numero" class="form-label fw-semibold small text-dark">Calle, Número y Referencias de Domicilio *</label>
                                <input type="text" class="form-control py-2_5 @error('direccion') is-invalid @enderror" id="calle_numero" name="calle_numero" value="{{ old('calle_numero', old('direccion')) }}" placeholder="Ej. Calle Principal #14, frente a la tienda de abarrotes, portón café" required oninput="actualizarDireccionCompleta()">
                                <input type="hidden" id="direccion" name="direccion" value="{{ old('direccion') }}">
                                @error('direccion')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="observaciones" class="form-label fw-semibold small text-dark">Observaciones adicionales (Opcional)</label>
                                <textarea class="form-control @error('observaciones') is-invalid @enderror" id="observaciones" name="observaciones" rows="2" placeholder="Horario en el que te encuentras en casa o detalles para el técnico...">{{ old('observaciones') }}</textarea>
                                @error('observaciones')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <input type="hidden" name="tipo_servicio" value="instalacion_nueva">
                        </div>
                    </div>

                    <!-- Botón de Envío -->
                    <div class="pt-3 border-top">
                        <button type="submit" class="btn btn-brand-primary btn-lg w-100 py-3 fw-bold shadow">
                            <i class="bi bi-calendar-check me-2"></i> Solicitar Instalación y Generar Folio
                        </button>
                        <p class="text-center text-muted small mt-2 mb-0">
                            <i class="bi bi-shield-check text-success me-1"></i> Sin cargos por adelantado. Paga hasta que tu servicio esté instalado y funcionando.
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
