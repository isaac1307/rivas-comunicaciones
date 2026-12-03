@extends('layouts.app')

@section('title', 'Zonas de Cobertura - Pinotepa Nacional y Comunidades')

@section('content')
<!-- SECCIÓN OSCURA DE ALTO CONTRASTE (#090D12) -->
<section class="py-5" style="background-color: var(--rivas-obsidian); color: #CBD5E1;">
    <div class="container py-4">
        <div class="row mb-5">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 mb-2">
                    <span class="status-dot"></span>
                    <span class="rivas-kicker-dark">Red Regional Activa · Expansión Continua</span>
                </div>
                <h1 class="rivas-h1 text-white mb-3">Comunidades y Zonas de Cobertura</h1>
                <p class="mb-0" style="color: #94A3B8; max-width: 680px;">
                    Conectamos hogares, escuelas y comercios con internet de alta velocidad y enlaces dedicados en Pinotepa Nacional, San Juan Colorado, Collantes y localidades vecinas.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Directorio de Localidades con Buscador Funcional -->
            <div class="col-lg-8">
                <div class="rivas-dark-panel p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2 pb-3" style="border-bottom: 1px solid var(--rivas-dark-surface);">
                        <div>
                            <h3 class="rivas-h3 text-white mb-1">Localidades con Servicio Activo</h3>
                            <span class="rivas-text-secondary" style="color: #94A3B8;">Verifica la disponibilidad técnica en tu comunidad</span>
                        </div>
                        <span class="d-inline-flex align-items-center gap-2 small fw-medium" style="color: var(--rivas-green);">
                            <span class="status-dot"></span> 9 localidades activas
                        </span>
                    </div>

                    <!-- Buscador Rápido de Comunidad -->
                    <div class="mb-4">
                        <div class="input-group">
                            <span class="input-group-text" style="background-color: var(--rivas-obsidian); border-color: var(--rivas-dark-surface); color: #94A3B8;">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" id="filtroComunidad" class="form-control border-start-0" placeholder="Escribe tu comunidad (ej. Collantes, San Juan Colorado, La Cruz...)" onkeyup="filtrarComunidades()" style="background-color: var(--rivas-obsidian); border-color: var(--rivas-dark-surface); color: #FFFFFF;">
                        </div>
                    </div>

                    <div class="row g-3" id="listaComunidades">
                        @php
                            $comunidades = [
                                ['nombre' => 'La Cruz Pinotepa Nacional', 'desc' => 'Instalación residencial y comercial disponible de 10 a 20 Mbps.'],
                                ['nombre' => 'El Carrizo Pinotepa', 'desc' => 'Cobertura completa en zona de El Carrizo con soporte local.'],
                                ['nombre' => 'Piedra Blanca', 'desc' => 'Enlaces estables para hogares, tienditas y estudiantes.'],
                                ['nombre' => 'Cerro de la Esperanza (El Chivo)', 'desc' => 'Servicio de alta potencia con línea de vista optimizada.'],
                                ['nombre' => 'Pocitos', 'desc' => 'Conexión continua sin caídas para toda la comunidad.'],
                                ['nombre' => 'Collantes', 'desc' => 'Cobertura amplia en Collantes para familias y negocios.'],
                                ['nombre' => 'La Boquilla', 'desc' => 'Señal de internet estable y soporte presencial ágil.'],
                                ['nombre' => 'Morelos', 'desc' => 'Acceso a paquetes de 10, 15 y 20 Mbps con módem incluido.'],
                                ['nombre' => 'San Juan Colorado', 'desc' => 'Presencia técnica y atención rápida para nuevas contrataciones.'],
                            ];
                        @endphp
                        @foreach ($comunidades as $com)
                            <div class="col-md-6 item-comunidad">
                                <div class="p-3 h-100 rounded-2" style="background-color: var(--rivas-obsidian); border: 1px solid var(--rivas-dark-surface);">
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="status-dot"></span>
                                        <h6 class="fw-semibold text-white mb-0">{{ $com['nombre'] }}</h6>
                                    </div>
                                    <p class="rivas-text-secondary mb-0" style="color: #94A3B8;">{{ $com['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Panel de Factibilidad Técnica -->
            <div class="col-lg-4">
                <div class="rivas-dark-panel p-4 h-100 d-flex flex-column">
                    <div class="mb-3">
                        <i class="bi bi-geo-alt fs-4" style="color: var(--rivas-cyan);"></i>
                    </div>
                    <h3 class="rivas-h3 text-white mb-2">¿Tu comunidad está cerca?</h3>
                    <p class="rivas-text-secondary mb-4" style="color: #94A3B8; line-height: 1.7;">
                        Continuamente instalamos nuevas torres y enlaces en la región. Envíanos tu ubicación por WhatsApp para que nuestros técnicos verifiquen la factibilidad hasta tu domicilio.
                    </p>

                    <div class="rivas-photo-frame-dark mb-4" style="height: 160px; border-radius: 8px; overflow: hidden; border: 1px solid var(--rivas-dark-surface);">
                        <img src="/img/trabajos/pagina-cobertura.webp" alt="Vista panorámica de cobertura regional Rivas" class="w-100 h-100 object-fit-cover">
                    </div>

                    <div class="d-flex flex-column gap-2 mt-auto">
                        <a href="{{ route('reservaciones.create') }}" class="btn btn-brand-primary w-100">
                            Agendar Instalación <i class="bi bi-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/529541234567?text=Hola,%20quisiera%20consultar%20si%20llega%20el%20internet%20a%20mi%20comunidad."
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-brand-outline-light w-100">
                            <i class="bi bi-whatsapp" style="color: var(--rivas-green);"></i> Consultar por WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
