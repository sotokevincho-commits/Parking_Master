@extends('layouts.parking')

@section('title', 'Reportes | Parking Master')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Reportes del Parqueadero</h1>
        <p class="subtitle">Consulta y descarga informes de ingresos, ocupación y reservas por periodo</p>
      </div>
    </header>

    <section class="card" style="margin-bottom: 1.2rem;">
      <form method="GET" action="{{ route('reportes.index') }}" class="form-row" style="align-items: end;">
        <input type="hidden" name="generar" value="1" />

        <div class="form-group" style="margin-bottom: 0;">
          <label for="tipo">Tipo de Reporte *</label>
          <select id="tipo" name="tipo" required>
            <option value="ingresos" {{ $tipo === 'ingresos' ? 'selected' : '' }}>Ingresos y Recaudo</option>
            <option value="ocupacion" {{ $tipo === 'ocupacion' ? 'selected' : '' }}>Ocupación de Celdas</option>
            <option value="reservas" {{ $tipo === 'reservas' ? 'selected' : '' }}>Reservas</option>
          </select>
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label for="desde">Fecha Inicio *</label>
          <input type="date" id="desde" name="desde" value="{{ $desde }}" required />
        </div>

        <div class="form-group" style="margin-bottom: 0;">
          <label for="hasta">Fecha Fin *</label>
          <input type="date" id="hasta" name="hasta" value="{{ $hasta }}" required />
        </div>

        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
          <button type="submit" class="btn btn-primary">Generar</button>

          @if($registros->isNotEmpty())
            <a href="{{ route('reportes.descargar', ['tipo' => $tipo, 'desde' => $desde, 'hasta' => $hasta]) }}" class="btn btn-success">
              Descargar CSV
            </a>
            <a href="{{ route('reportes.imprimir', ['tipo' => $tipo, 'desde' => $desde, 'hasta' => $hasta]) }}" target="_blank" class="btn btn-edit">
              Imprimir / PDF
            </a>
          @endif
        </div>
      </form>
    </section>

    @if($registros->isEmpty())
      <div class="card" style="border-left: 4px solid #f59e0b; padding: 1rem 1.2rem;">
        No existe información registrada para el reporte de <strong>{{ $tipo }}</strong> entre el <strong>{{ $desde }}</strong> y el <strong>{{ $hasta }}</strong>.
      </div>
    @else
      @if($tipo === 'ingresos')
        <section class="kpi-grid" style="margin-bottom: 1.2rem;">
          <div class="kpi-card">
            <span class="kpi-label">Pagos en el Periodo</span>
            <strong class="kpi-value">{{ $resumen['total_registros'] }}</strong>
          </div>
          <div class="kpi-card revenue">
            <span class="kpi-label">Total Recaudado</span>
            <strong class="kpi-value">${{ number_format($resumen['total_recaudado'], 0, ',', '.') }}</strong>
          </div>
        </section>

        <section class="card table-section">
          <div class="card-header">
            <h3>Detalle de Ingresos ({{ $desde }} al {{ $hasta }})</h3>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Pago #</th>
                  <th>Placa</th>
                  <th>Celda</th>
                  <th>Fecha Pago</th>
                  <th>Método</th>
                  <th>Monto</th>
                </tr>
              </thead>
              <tbody>
                @foreach($registros as $pago)
                  <tr>
                    <td><strong>#{{ $pago->idPago }}</strong></td>
                    <td>{{ $pago->movimiento->placaVehiculo ?? 'N/A' }}</td>
                    <td>{{ $pago->movimiento->numeroEspacio ?? 'N/A' }}</td>
                    <td>{{ $pago->fecha?->format('d/m/Y h:i A') }}</td>
                    <td>{{ $pago->metodoPago }}</td>
                    <td><strong>${{ number_format($pago->monto, 0, ',', '.') }}</strong></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      @elseif($tipo === 'ocupacion')
        <section class="kpi-grid" style="margin-bottom: 1.2rem;">
          <div class="kpi-card">
            <span class="kpi-label">Ingresos en Periodo</span>
            <strong class="kpi-value">{{ $resumen['total_registros'] }}</strong>
          </div>
          <div class="kpi-card available">
            <span class="kpi-label">Celdas Disponibles Hoy</span>
            <strong class="kpi-value">{{ $resumen['disponibles'] }}</strong>
          </div>
          <div class="kpi-card occupied">
            <span class="kpi-label">Celdas Ocupadas Hoy</span>
            <strong class="kpi-value">{{ $resumen['ocupados'] }}</strong>
          </div>
        </section>

        <section class="card table-section">
          <div class="card-header">
            <h3>Uso por Espacio de Parqueo ({{ $desde }} al {{ $hasta }})</h3>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Parqueadero</th>
                  <th>Celda</th>
                  <th>Tipo Vehículo</th>
                  <th>Estado Actual</th>
                  <th>Vehículos Atendidos</th>
                </tr>
              </thead>
              <tbody>
                @foreach($registros as $espacio)
                  <tr>
                    <td>{{ $espacio->nombreParqueadero }}</td>
                    <td><strong>{{ $espacio->numero }}</strong></td>
                    <td>{{ $espacio->tipoVehiculo ?? 'General' }}</td>
                    <td>{{ $espacio->estado }}</td>
                    <td><strong>{{ $espacio->movimientos_periodo }}</strong></td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      @else
        <section class="card table-section">
          <div class="card-header">
            <h3>Reservas Registradas ({{ $registros->count() }})</h3>
          </div>
          <div class="table-responsive">
            <table>
              <thead>
                <tr>
                  <th>Reserva #</th>
                  <th>Cliente</th>
                  <th>Parqueadero</th>
                  <th>Celda</th>
                  <th>Fecha y Hora</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                @foreach($registros as $reserva)
                  <tr>
                    <td><strong>#{{ $reserva->idReserva }}</strong></td>
                    <td>{{ $reserva->usuario->nombre ?? 'Usuario #' . $reserva->idUsuario }}</td>
                    <td>{{ $reserva->nombreParqueadero }}</td>
                    <td>{{ $reserva->numeroEspacio }}</td>
                    <td>{{ $reserva->fechaHora?->format('d/m/Y h:i A') }}</td>
                    <td>{{ $reserva->estado }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </section>
      @endif
    @endif
  </main>
</div>
@endsection