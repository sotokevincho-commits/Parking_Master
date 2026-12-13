@extends('layouts.parking')

@section('title', 'Historial de Movimientos | Parking Master')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Historial de Movimientos</h1>
        <p class="subtitle">Registro permanente de ingresos, salidas y cobros en base de datos</p>
      </div>
      @if(Auth::user()->esAdmin())
        <a href="{{ route('reportes.index') }}" class="btn btn-primary">Ir a Reportes</a>
      @endif
    </header>

    <section class="kpi-grid" style="margin-bottom: 1.2rem;">
      <div class="kpi-card">
        <span class="kpi-label">Salidas Registradas</span>
        <strong class="kpi-value">{{ $historial->count() }}</strong>
      </div>
      <div class="kpi-card revenue">
        <span class="kpi-label">Total Cobrado en Consulta</span>
        <strong class="kpi-value">${{ number_format($historial->sum('tarifaCalculada'), 0, ',', '.') }}</strong>
      </div>
    </section>

    <section class="card" style="margin-bottom: 1.2rem;">
      <form method="GET" action="{{ route('parking.historial') }}" class="form-row" style="align-items: end;">
        <div class="form-group" style="margin-bottom: 0;">
          <label for="placa">Buscar Placa</label>
          <input type="text" id="placa" name="placa" value="{{ request('placa') }}" placeholder="Ej: ABC-123" />
        </div>
        <div class="form-group" style="margin-bottom: 0;">
          <label for="desde">Desde</label>
          <input type="date" id="desde" name="desde" value="{{ request('desde') }}" />
        </div>
        <div class="form-group" style="margin-bottom: 0;">
          <label for="hasta">Hasta</label>
          <input type="date" id="hasta" name="hasta" value="{{ request('hasta') }}" />
        </div>
        <div style="display: flex; gap: 0.5rem;">
          <button type="submit" class="btn btn-primary">Filtrar</button>
          <a href="{{ route('parking.historial') }}" class="btn btn-edit">Limpiar</a>
        </div>
      </form>
    </section>

    <section class="card table-section">
      <div class="card-header">
        <h3>Vehículos Finalizados ({{ $historial->count() }})</h3>
      </div>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>Mov #</th>
              <th>Placa</th>
              <th>Tipo</th>
              <th>Celda</th>
              <th>Ingreso</th>
              <th>Salida</th>
              <th>Método Pago</th>
              <th>Total Cobrado</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($historial as $item)
              @php
                $pago = $item->pagos->first();
              @endphp
              <tr>
                <td><strong>#{{ str_pad($item->idMovimiento, 5, '0', STR_PAD_LEFT) }}</strong></td>
                <td><strong>{{ $item->placaVehiculo }}</strong></td>
                <td>{{ $item->tipoVehiculoTarifa }}</td>
                <td>{{ $item->numeroEspacio }}</td>
                <td>{{ $item->horaIngreso?->format('d/m/Y h:i A') }}</td>
                <td>{{ $item->horaSalida?->format('d/m/Y h:i A') }}</td>
                <td>{{ $pago->metodoPago ?? 'Pendiente' }}</td>
                <td><strong>${{ number_format($item->tarifaCalculada ?? 0, 0, ',', '.') }}</strong></td>
              </tr>
            @empty
              <tr>
                <td colspan="8" style="text-align:center; color:#94a3b8;">
                  No hay movimientos finalizados en el historial.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </main>
</div>
@endsection