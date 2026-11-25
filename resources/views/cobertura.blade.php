@extends('layouts.app')

@section('title', 'Zonas de Cobertura - Pinotepa Nacional y Comunidades')

@section('content')
<!-- Header Cobertura -->
<section class="py-5" style="background: linear-gradient(180deg, #0a1128 0%, #0d1838 100%); border-bottom: 1px solid rgba(255,255,255,0.06);">
    <div class="container py-3 text-center">
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1_5 rounded-pill mb-3" style="background-color: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.12);">
            <span class="status-dot"></span>
            <span class="text-light small fw-medium" style="font-size: 0.8125rem;">Cobertura Activa en la Región • Expansión Continua</span>
        </div>
        <h1 class="display-5 fw-extrabold text-white tracking-tight mb-2">Comunidades y Zonas de Cobertura</h1>
        <p class="lead text-light opacity-80 mx-auto mb-0" style="max-width: 680px; font-size: 1.1rem; line-height: 1.7;">
            Conectamos a hogares, escuelas y comercios con internet de alta velocidad y enlaces dedicados en Pinotepa Nacional, San Juan Colorado, Collantes y localidades vecinas.
        </p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="card border rounded-4 p-4 bg-white shadow-sm mb-4" style="border-color: var(--rc-border) !important;">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 pb-3 border-bottom">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark fs-5"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Localidades con Servicio Activo</h4>
                        <small class="text-secondary">Verifica la disponibilidad técnica en tu comunidad</small>
                    </div>
                    <span class="badge py-2 px-3 rounded-pill text-success" style="background-color: #ecfdf5; border: 1px solid #a7f3d0; font-weight: 600;">
                        <i class="bi bi-broadcast me-1"></i> Red Operativa
                    </span>
                </div>

                <!-- Buscador Rápido de Comunidad -->
                <div class="mb-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="bi bi-search"></i></span>
                        <input type="text" id="filtroComunidad" class="form-control bg-light border-start-0" placeholder="Escribe tu comunidad (ej. Collantes, San Juan Colorado, La Cruz...)" onkeyup="filtrarComunidades()">
                    </div>
                </div>

                <div class="row g-3" id="listaComunidades">
                    <!-- Grupo 1 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> La Cruz Pinotepa Nacional</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Instalación residencial y comercial disponible de 10 a 20 Mbps.</p>
                        </div>
                    </div>

                    <!-- Grupo 2 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> El Carrizo Pinotepa</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Cobertura completa en zona de El Carrizo con soporte local.</p>
                        </div>
                    </div>

                    <!-- Grupo 3 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> Piedra Blanca</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Enlaces estables para hogares, tienditas y estudiantes.</p>
                        </div>
                    </div>

                    <!-- Grupo 4 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> Cerro de la Esperanza (El Chivo)</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Servicio de alta potencia con línea de vista optimizada.</p>
                        </div>
                    </div>

                    <!-- Grupo 5 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> Pocitos</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Conexión continua sin caídas para toda la comunidad.</p>
                        </div>
                    </div>

                    <!-- Grupo 6 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> Collantes</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Cobertura amplia en Collantes para familias y negocios.</p>
                        </div>
                    </div>

                    <!-- Grupo 7 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> La Boquilla</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Señal de internet estable y soporte presencial ágil.</p>
                        </div>
                    </div>

                    <!-- Grupo 8 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> Morelos</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Acceso a paquetes de 10, 15 y 20 Mbps con módem incluido.</p>
                        </div>
                    </div>

                    <!-- Grupo 9 -->
                    <div class="col-md-6 item-comunidad">
                        <div class="border rounded-3 p-3 bg-light h-100" style="border-color: var(--rc-border) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-check-circle-fill text-success me-2"></i> San Juan Colorado</h6>
                                <span class="badge bg-success-subtle text-success small">Activo</span>
                            </div>
                            <p class="small text-secondary mb-0">Presencia técnica y atención rápida para nuevas contrataciones.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card rounded-4 p-4 text-white shadow-sm h-100" style="background-color: var(--rc-dark); border: 1px solid rgba(255,255,255,0.08);">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-pin-map-fill text-primary fs-4"></i>
                    <h5 class="fw-bold text-white mb-0">¿Tu comunidad está cerca?</h5>
                </div>
                <p class="small text-light opacity-80 mb-4" style="line-height: 1.7;">
                    Continuamente instalamos nuevas torres y enlaces en la región. Envíanos tu ubicación por WhatsApp para que nuestros técnicos verifiquen la línea de vista hasta tu domicilio.
                </p>
                <div class="d-flex flex-column gap-2 mt-auto">
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary w-100 py-2_5 fw-semibold">
                        <i class="bi bi-calendar-check me-1"></i> Agendar Instalación
                    </a>
                    <a href="https://wa.me/529541234567?text=Hola,%20quisiera%20consultar%20si%20llega%20el%20internet%20a%20mi%20comunidad." 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn btn-brand-outline-light w-100 py-2_5">
                        <i class="bi bi-whatsapp text-success me-1"></i> Consultar por WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function filtrarComunidades() {
        var input = document.getElementById('filtroComunidad').value.toLowerCase();
        var items = document.querySelectorAll('.item-comunidad');
        items.forEach(function(item) {
            var text = item.textContent.toLowerCase();
            if (text.includes(input)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    }
</script>
@endpush
@endsection
