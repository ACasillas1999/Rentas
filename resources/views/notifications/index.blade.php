@extends('layouts.app')

@section('title', 'Notificaciones de Vencimiento')

@section('content')
    <div class="page-head" style="display: flex; justify-content: space-between; align-items: flex-start;">
        <div>
            <h1>Gestión de Notificaciones</h1>
            <p class="muted">Configura alertas por WhatsApp (30, 20, 10 días y día final) para contratos próximos a vencer.</p>
        </div>
        @if(auth()->user()->hasPermission('notifications.manage'))
            <div>
                <form method="POST" action="{{ route('notifications.run') }}">
                    @csrf
                    <button type="submit" class="btn btn-primary" style="background:#0f172a; border-color:#0f172a;">
                        🚀 Ejecutar Proceso Ahora
                    </button>
                </form>
            </div>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-ok">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-bad">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-bad">
            <ul style="margin: 0; padding-left: 1.2rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <h3>Contratos Activos</h3>
        <p class="muted" style="margin-bottom: 1.5rem;">Total de contratos activos con/sin alertas de WhatsApp configuradas. Al renovar un contrato, sus reglas se copian automáticamente.</p>
        
        <table>
            <thead>
                <tr>
                    <th>Unidad / Inquilino</th>
                    <th>Vencimiento</th>
                    <th>Días Restantes</th>
                    <th>WhatsApp Configurados</th>
                    <th style="text-align: right;">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($leases as $lease)
                    @php
                        $days = $lease->end_date ? (int) \Carbon\Carbon::today()->diffInDays(\Carbon\Carbon::parse($lease->end_date)->startOfDay(), false) : null;
                        $statusClass = $days === null ? 'badge-muted' : ($days <= 30 ? ($days <= 0 ? 'badge-bad' : 'badge-warn') : 'badge-ok');
                    @endphp
                    <tr>
                        <td>
                            <div style="font-weight: 700; color: #1e293b;">{{ $lease->unit->code }}</div>
                            <div style="font-size: 0.85rem; color: var(--muted);">{{ $lease->tenant->full_name }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $lease->end_date ? $lease->end_date->format('d/m/Y') : 'Sin fecha' }}</div>
                            <div style="font-size: 0.8rem; color: var(--muted);">#{{ $lease->contract_number }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $statusClass }}">
                                @if($days === null)
                                    Indefinido
                                @elseif($days < 0)
                                    Vencido hace {{ abs($days) }} días
                                @elseif($days === 0)
                                    Vence Hoy
                                @else
                                    {{ $days }} días restantes
                                @endif
                            </span>
                        </td>
                        <td>
                            @if($lease->notifications->count() > 0)
                                <div style="display: flex; flex-direction: column; gap: 0.4rem;">
                                    @foreach($lease->notifications as $notif)
                                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; background: #f1f5f9; padding: 0.35rem 0.6rem; border-radius: 6px; font-size: 0.85rem;">
                                            <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.35rem;">
                                                @if($notif->whatsapp)
                                                    <span style="font-weight: 600;">💬 +{{ $notif->whatsapp }}</span>
                                                @elseif($notif->email)
                                                    <span class="muted" title="Regla anterior sin WhatsApp">📧 {{ $notif->email }}</span>
                                                @endif
                                                @if($notif->notify_30_days)
                                                    <span class="day-pill {{ $notif->sent_30_days_at ? 'day-pill-sent' : '' }}">30d{{ $notif->sent_30_days_at ? ' ✓' : '' }}</span>
                                                @endif
                                                @if($notif->notify_20_days)
                                                    <span class="day-pill {{ $notif->sent_20_days_at ? 'day-pill-sent' : '' }}">20d{{ $notif->sent_20_days_at ? ' ✓' : '' }}</span>
                                                @endif
                                                @if($notif->notify_10_days)
                                                    <span class="day-pill {{ $notif->sent_10_days_at ? 'day-pill-sent' : '' }}">10d{{ $notif->sent_10_days_at ? ' ✓' : '' }}</span>
                                                @endif
                                                @if($notif->notify_end_date)
                                                    <span class="day-pill {{ $notif->sent_end_date_at ? 'day-pill-sent' : '' }}">Hoy{{ $notif->sent_end_date_at ? ' ✓' : '' }}</span>
                                                @endif
                                            </div>
                                            @if(auth()->user()->hasPermission('notifications.manage'))
                                                <form method="POST" action="{{ route('notifications.destroy', $notif) }}" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="border:none; background:none; color:#dc2626; cursor:pointer; font-size: 1rem;" onclick="return confirm('¿Eliminar esta alerta?')">&times;</button>
                                                </form>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span class="muted" style="font-style: italic;">Sin notificaciones</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            @if(auth()->user()->hasPermission('notifications.manage'))
                                <button type="button" class="btn btn-primary btn-sm" 
                                        onclick="openNotificationModal('{{ $lease->id }}', '{{ e($lease->tenant->full_name) }}', '{{ e($lease->unit->code) }}')">
                                    + Agregar Alerta
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; padding: 2rem;">No hay contratos activos para notificar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('modals')
    <div class="modal-overlay" id="modal-notif">
        <div class="modal-dialog">
            <div class="modal-head">
                <h3 class="modal-title">Nueva Notificación por WhatsApp</h3>
                <button type="button" class="modal-close" onclick="closeNotificationModal()">&times;</button>
            </div>
            <div class="modal-body">
                <p class="modal-note" id="modal-lease-info"></p>
                <form method="POST" action="{{ route('notifications.store') }}">
                    @csrf
                    <input type="hidden" name="lease_id" id="modal-lease-id">
                    
                    <div style="margin-bottom: 1rem;">
                        <label for="notif-whatsapp">Número de WhatsApp (con código de país)</label>
                        <input type="text" name="whatsapp" id="notif-whatsapp" required placeholder="5215512345678" inputmode="tel">
                        <p class="muted" style="font-size: 0.78rem; margin-top: 0.3rem;">Ejemplo México: <code>521</code> + 10 dígitos (sin espacios ni símbolos).</p>
                    </div>

                    <div style="background: #f8fafc; padding: 1rem; border-radius: 10px; border: 1px solid #e2e8f0;">
                        <label style="margin-bottom: 0.8rem; display: block; color: #475569;">Opciones de Aviso:</label>
                        
                        <div style="display: flex; flex-direction: column; gap: 0.8rem;">
                            <label style="display: flex; align-items: center; gap: 0.6rem; font-weight: 500; cursor: pointer;">
                                <input type="checkbox" name="notify_30_days" value="1" checked style="width: auto;"> 
                                📅 30 días antes
                            </label>
                            
                            <label style="display: flex; align-items: center; gap: 0.6rem; font-weight: 500; cursor: pointer;">
                                <input type="checkbox" name="notify_20_days" value="1" checked style="width: auto;"> 
                                📅 20 días antes
                            </label>

                            <label style="display: flex; align-items: center; gap: 0.6rem; font-weight: 500; cursor: pointer;">
                                <input type="checkbox" name="notify_10_days" value="1" checked style="width: auto;"> 
                                📅 10 días antes
                            </label>
                            
                            <label style="display: flex; align-items: center; gap: 0.6rem; font-weight: 500; cursor: pointer;">
                                <input type="checkbox" name="notify_end_date" value="1" checked style="width: auto;"> 
                                🚨 El mismo día del vencimiento
                            </label>
                        </div>
                    </div>

                    <div class="form-actions" style="margin-top: 1.5rem;">
                        <button type="submit" class="btn btn-primary">Guardar Configuración</button>
                        <button type="button" class="btn btn-light" onclick="closeNotificationModal()">Cancelar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('styles')
<style>
    .btn-sm { padding: 0.3rem 0.6rem; font-size: 0.8rem; }
    input[type="checkbox"] { height: 20px; width: 20px; }
    .day-pill {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.1rem 0.4rem;
        border-radius: 999px;
        background: #e2e8f0;
        color: #334155;
    }
    .day-pill-sent {
        background: #dcfce7;
        color: #166534;
    }
</style>
@endpush

@push('scripts')
<script>
    function openNotificationModal(leaseId, tenantName, unitCode) {
        document.getElementById('modal-lease-id').value = leaseId;
        document.getElementById('modal-lease-info').textContent = 'Configurando alertas para: ' + tenantName + ' (' + unitCode + ')';
        document.getElementById('modal-notif').classList.add('is-open');
        document.body.classList.add('modal-open');
    }

    function closeNotificationModal() {
        document.getElementById('modal-notif').classList.remove('is-open');
        document.body.classList.remove('modal-open');
    }
</script>
@endpush
