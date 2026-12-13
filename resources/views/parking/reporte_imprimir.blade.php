<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte {{ ucfirst($tipo) }} | Parking Master</title>
  <style>
    body { font-family: Arial, sans-serif; color: #111827; margin: 2rem; }
    .header { display: flex; justify-content: space-between; border-bottom: 2px solid #111827; padding-bottom: 1rem; margin-bottom: 1.5rem; }
    h1 { margin: 0; font-size: 1.4rem; }
    p { margin: 0.25rem 0; font-size: 0.9rem; color: #4b5563; }
    table { width: 100%; border-collapse: collapse; margin-top: 1rem; font-size: 0.88rem; }
    th, td { border: 1px solid #d1d5db; padding: 0.55rem; text-align: left; }
    th { background: #f3f4f6; }
    .total { margin-top: 1rem; text-align: right; font-size: 1.05rem; font-weight: bold; }
    @media print { .no-print { display: none; } }
  </style>
</head>
<body onload="window.print()">
  <div class="no-print" style="margin-bottom: 1rem;">
    <button onclick="window.print()" style="padding: 0.5rem 1rem; cursor: pointer;">Imprimir / Guardar PDF</button>
  </div>

  <div class="header">
    <div>
      <h1>PARKING MASTER — Reporte de {{ ucfirst($tipo) }}</h1>
      <p>Periodo consultado: {{ $desde }} al {{ $hasta }}</p>
    </div>
    <div style="text-align: right;">
      <p>Generado: {{ now()->format('d/m/Y h:i A') }}</p>
      <p>Por: {{ Auth::user()->name ?? 'Administrador' }}</p>
    </div>
  </div>

  @if($tipo === 'ingresos')
    <table>
      <thead>
        <tr>
          <th>Pago #</th>
          <th>Placa</th>
          <th>Celda</th>
          <th>Fecha</th>
          <th>Método</th>
          <th>Monto</th>
        </tr>
      </thead>
      <tbody>
        @foreach($registros as $pago)
          <tr>
            <td>#{{ $pago->idPago }}</td>
            <td>{{ $pago->movimiento->placaVehiculo ?? 'N/A' }}</td>
            <td>{{ $pago->movimiento->numeroEspacio ?? 'N/A' }}</td>
            <td>{{ $pago->fecha?->format('d/m/Y h:i A') }}</td>
            <td>{{ $pago->metodoPago }}</td>
            <td>${{ number_format($pago->monto, 0, ',', '.') }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
    <div class="total">Total Recaudado: ${{ number_format($resumen['total_recaudado'], 0, ',', '.') }}</div>
  @elseif($tipo === 'ocupacion')
    <table>
      <thead>
        <tr>
          <th>Parqueadero</th>
          <th>Celda</th>
          <th>Tipo Vehículo</th>
          <th>Estado Actual</th>
          <th>Movimientos en Periodo</th>
        </tr>
      </thead>
      <tbody>
        @foreach($registros as $espacio)
          <tr>
            <td>{{ $espacio->nombreParqueadero }}</td>
            <td>{{ $espacio->numero }}</td>
            <td>{{ $espacio->tipoVehiculo ?? 'General' }}</td>
            <td>{{ $espacio->estado }}</td>
            <td>{{ $espacio->movimientos_periodo }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @else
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
            <td>#{{ $reserva->idReserva }}</td>
            <td>{{ $reserva->usuario->nombre ?? 'Usuario #' . $reserva->idUsuario }}</td>
            <td>{{ $reserva->nombreParqueadero }}</td>
            <td>{{ $reserva->numeroEspacio }}</td>
            <td>{{ $reserva->fechaHora?->format('d/m/Y h:i A') }}</td>
            <td>{{ $reserva->estado }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  @endif
</body>
</html>