@extends('layouts.app')

@section('title', 'Detalle de Solicitud ' . $reservacion->folio . ' - Rivas Comunicaciones')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Alerta de Éxito al recién registrarse -->
            @if (session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-4 p-4 mb-4 d-flex align-items-center gap-3">
                    <div class="fs-2 text-success"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <h5 class="fw-bold mb-1">¡Solicitud Generada Exitosamente!</h5>
                        <p class="mb-0 small text-secondary">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Cabecera del Folio -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <div>
                    <span class="text-secondary small fw-semibold text-uppercase">Consulta de Trámite</span>
                    <h2 class="display-6 fw-extrabold text-dark tracking-tight mb-0">
                        Folio: <span class="text-primary font-monospace">{{ $reservacion->folio }}</span>
                    </h2>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-secondary btn-sm px-3" onclick="copiarFolio('{{ $reservacion->folio }}')" id="btnCopiarFolio">
                        <i class="bi bi-clipboard me-1"></i> Copiar Folio
                    </button>
                    <a href="{{ route('reservaciones.create') }}" class="btn btn-outline-primary btn-sm px-3">
                        <i class="bi bi-plus-circle me-1"></i> Nueva Solicitud
                    </a>
                </div>
            </div>

            <!-- Bloque Destacado de Confirmación por WhatsApp -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-white" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%);">
                <div class="d-flex align-items-center gap-3 flex-wrap flex-md-nowrap">
                    <div class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle shadow-sm" style="width: 52px; height: 52px; font-size: 1.8rem; flex-shrink: 0;">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h5 class="fw-bold mb-1 text-white">¿Deseas confirmar la hora de tu cuadrilla de inmediato?</h5>
                        <p class="small text-white opacity-90 mb-0">Envía tu folio por WhatsApp para que nuestro equipo técnico programe la ruta de instalación en tu comunidad sin demora.</p>
                    </div>
                </div>
                <div class="mt-3 pt-3 border-top border-white border-opacity-25 text-md-end text-center">
                    <a href="https://wa.me/529541234567?text={{ urlencode('Hola Rivas Comunicaciones, acabo de registrar mi solicitud de instalación con folio ' . $reservacion->folio . ' a nombre de ' . $reservacion->nombre_solicitante . ' (' . ($reservacion->plan ? $reservacion->plan->nombre : 'Servicio') . '). Me gustaría confirmar la fecha de instalación.') }}" 
                       target="_blank" 
                       rel="noopener noreferrer" 
                       class="btn btn-light text-success fw-bold px-4 py-2_5 shadow-sm d-inline-flex align-items-center gap-2">
                        <i class="bi bi-whatsapp fs-5"></i> Confirmar Cita por WhatsApp
                    </a>
                </div>
            </div>

            <!-- Estatus del Trámite -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white" style="border: 1px solid var(--rc-border) !important;">
                <h6 class="fw-bold text-dark mb-3">Estatus de la Solicitud</h6>
                <div class="p-3 rounded-3 bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="small text-muted d-block">Estado actual:</span>
                        @php
                            $estadoMap = [
                                'pendiente' => ['label' => 'Pendiente de confirmación técnica', 'color' => '#d97706'],
                                'programada' => ['label' => 'Programada en ruta', 'color' => '#2563eb'],
                                'completada' => ['label' => 'Instalación Completada', 'color' => '#16a34a'],
                                'cancelada' => ['label' => 'Cancelada', 'color' => '#dc2626'],
                            ];
                            $curr = $estadoMap[$reservacion->estado] ?? ['label' => ucfirst($reservacion->estado), 'color' => '#64748b'];
                        @endphp
                        <span class="fw-bold" style="color: {{ $curr['color'] }};">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.55rem; vertical-align: middle;"></i>
                            {{ $curr['label'] }}
                        </span>
                    </div>
                    <div class="text-md-end">
                        <span class="small text-muted d-block">Fecha de Registro:</span>
                        <span class="fw-semibold text-dark">{{ $reservacion->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>

            <!-- Datos de la Reservación -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white" style="border: 1px solid var(--rc-border) !important;">
                <h5 class="fw-bold text-dark mb-4 border-bottom pb-3">Detalle del Servicio Solicitado</h5>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <span class="small text-muted d-block">Solicitante:</span>
                        <div class="fw-bold text-dark fs-5">{{ $reservacion->nombre_solicitante }}</div>
                    </div>

                    <div class="col-md-6">
                        <span class="small text-muted d-block">Teléfono Celular:</span>
                        <div class="fw-bold text-dark fs-5"><i class="bi bi-telephone-fill me-1 text-primary"></i> {{ $reservacion->telefonoEnmascarado() }}</div>
                    </div>

                    <div class="col-md-6">
                        <span class="small text-muted d-block">Correo Electrónico:</span>
                        <div class="fw-semibold text-dark">{{ $reservacion->correo_electronico ? substr($reservacion->correo_electronico, 0, 3).'***@***' : 'No especificado' }}</div>
                    </div>

                    <div class="col-md-6">
                        <span class="small text-muted d-block">Tipo de Solicitud:</span>
                        <div class="fw-semibold text-dark text-capitalize">{{ str_replace('_', ' ', $reservacion->tipo_servicio) }}</div>
                    </div>

                    <div class="col-md-12">
                        <span class="small text-muted d-block">Dirección de Instalación:</span>
                        <div class="fw-semibold text-dark fs-6"><i class="bi bi-geo-alt-fill me-1 text-primary"></i> {{ $reservacion->direccionEnmascarada() }}</div>
                    </div>

                    <div class="col-md-6">
                        <span class="small text-muted d-block">Plan de Internet:</span>
                        @if ($reservacion->plan)
                            <div class="fw-bold text-primary fs-5">{{ $reservacion->plan->nombre }}</div>
                            <div class="small text-secondary">{{ $reservacion->plan->velocidad_descarga }} Mbps Simétricos • ${{ number_format($reservacion->plan->precio_mensual, 2) }}/mes</div>
                        @else
                            <div class="text-muted">Por definir con el asesor técnico</div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <span class="small text-muted d-block">Fecha Solicitada para Visita:</span>
                        <div class="fw-bold text-dark fs-5">
                            <i class="bi bi-calendar-event me-1 text-primary"></i>
                            {{ $reservacion->fecha_solicitada ? $reservacion->fecha_solicitada->format('d/m/Y') : 'Por agendar' }}
                        </div>
                    </div>

                    @if ($reservacion->observaciones)
                        <div class="col-md-12">
                            <span class="small text-muted d-block">Observaciones y Referencias:</span>
                            <div class="p-3 bg-light rounded-3 text-secondary small mt-1">
                                {{ $reservacion->observaciones }}
                            </div>
                        </div>
                    @endif
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span class="text-muted small">Guarda este folio para consultar el avance de tu instalación en cualquier momento.</span>
                    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                        <i class="bi bi-printer me-1"></i> Imprimir Folio
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function copiarFolio(folio) {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(folio).then(function() {
                var btn = document.getElementById('btnCopiarFolio');
                if (btn) {
                    var orig = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-check-lg me-1 text-success"></i> ¡Copiado!';
                    setTimeout(function() {
                        btn.innerHTML = orig;
                    }, 2500);
                }
            });
        }
    }
</script>
@endpush
