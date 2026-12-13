<?php

namespace App\Http\Controllers;

use App\Models\Espacioparqueo;
use App\Models\Movimiento;
use App\Models\Pago;
use App\Models\Reporte;
use App\Models\Reserva;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReporteController extends Controller
{
    public function index(Request $request)
    {
        $tipo = $request->input('tipo', 'ingresos');
        $desde = $request->input('desde', Carbon::now()->subMonths(3)->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', Carbon::now()->toDateString());

        $datos = $this->consultarDatosReporte($tipo, $desde, $hasta);

        if ($request->has('generar')) {
            Reporte::create([
                'idUsuario' => Auth::user()?->perfil?->idUsuario,
                'tipo' => ucfirst($tipo),
                'fechaGeneracion' => now(),
                'periodo' => $desde . ' al ' . $hasta,
            ]);
        }

        return view('parking.reportes', [
            'tipo' => $tipo,
            'desde' => $desde,
            'hasta' => $hasta,
            'registros' => $datos['registros'],
            'resumen' => $datos['resumen'],
        ]);
    }

    public function descargarCsv(Request $request)
    {
        $tipo = $request->input('tipo', 'ingresos');
        $desde = $request->input('desde', Carbon::now()->subMonths(3)->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', Carbon::now()->toDateString());

        $datos = $this->consultarDatosReporte($tipo, $desde, $hasta);
        $registros = $datos['registros'];

        $nombreArchivo = "reporte_{$tipo}_{$desde}_a_{$hasta}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$nombreArchivo}\"",
        ];

        $callback = function () use ($tipo, $registros) {
            $salida = fopen('php://output', 'w');
            fprintf($salida, chr(0xEF) . chr(0xBB) . chr(0xBF));

            if ($tipo === 'ingresos') {
                fputcsv($salida, ['ID Pago', 'Movimiento', 'Placa', 'Tipo Vehiculo', 'Celda', 'Ingreso', 'Salida', 'Metodo Pago', 'Monto'], ';');
                foreach ($registros as $item) {
                    fputcsv($salida, [
                        $item->idPago,
                        $item->idMovimiento,
                        $item->movimiento?->placaVehiculo ?? 'N/A',
                        $item->movimiento?->tipoVehiculoTarifa ?? 'N/A',
                        $item->movimiento?->numeroEspacio ?? 'N/A',
                        $item->movimiento?->horaIngreso?->format('Y-m-d H:i') ?? '',
                        $item->movimiento?->horaSalida?->format('Y-m-d H:i') ?? '',
                        $item->metodoPago,
                        $item->monto,
                    ], ';');
                }
            } elseif ($tipo === 'ocupacion') {
                fputcsv($salida, ['Parqueadero', 'Celda', 'Tipo Vehiculo', 'Estado Actual', 'Vehiculos Atendidos'], ';');
                foreach ($registros as $item) {
                    fputcsv($salida, [
                        $item->nombreParqueadero,
                        $item->numero,
                        $item->tipoVehiculo ?? 'General',
                        $item->estado,
                        $item->movimientos_periodo,
                    ], ';');
                }
            } else {
                fputcsv($salida, ['ID Reserva', 'Cliente', 'Parqueadero', 'Celda', 'Fecha y Hora', 'Estado'], ';');
                foreach ($registros as $item) {
                    fputcsv($salida, [
                        $item->idReserva,
                        $item->usuario?->nombre ?? 'Usuario #' . $item->idUsuario,
                        $item->nombreParqueadero,
                        $item->numeroEspacio,
                        $item->fechaHora?->format('Y-m-d H:i') ?? '',
                        $item->estado,
                    ], ';');
                }
            }

            fclose($salida);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function imprimir(Request $request)
    {
        $tipo = $request->input('tipo', 'ingresos');
        $desde = $request->input('desde', Carbon::now()->subMonths(3)->startOfMonth()->toDateString());
        $hasta = $request->input('hasta', Carbon::now()->toDateString());

        $datos = $this->consultarDatosReporte($tipo, $desde, $hasta);

        return view('parking.reporte_imprimir', [
            'tipo' => $tipo,
            'desde' => $desde,
            'hasta' => $hasta,
            'registros' => $datos['registros'],
            'resumen' => $datos['resumen'],
        ]);
    }

    private function consultarDatosReporte(string $tipo, string $desde, string $hasta): array
    {
        if ($tipo === 'ingresos') {
            $registros = Pago::with('movimiento')
                ->whereDate('fecha', '>=', $desde)
                ->whereDate('fecha', '<=', $hasta)
                ->orderByDesc('fecha')
                ->get();

            return [
                'registros' => $registros,
                'resumen' => [
                    'total_registros' => $registros->count(),
                    'total_recaudado' => $registros->sum('monto'),
                ],
            ];
        }

        if ($tipo === 'ocupacion') {
            $espacios = Espacioparqueo::orderBy('nombreParqueadero')->orderBy('numero')->get();
            $conteos = Movimiento::whereDate('horaIngreso', '>=', $desde)
                ->whereDate('horaIngreso', '<=', $hasta)
                ->get()
                ->groupBy(fn ($m) => $m->numeroEspacio . '|' . $m->nombreParqueadero);

            $registros = $espacios->map(function ($espacio) use ($conteos) {
                $clave = $espacio->numero . '|' . $espacio->nombreParqueadero;
                $espacio->movimientos_periodo = $conteos->has($clave) ? $conteos->get($clave)->count() : 0;
                return $espacio;
            });

            return [
                'registros' => $registros,
                'resumen' => [
                    'total_registros' => $registros->sum('movimientos_periodo'),
                    'disponibles' => $espacios->filter(fn ($e) => strtolower((string) $e->estado) === 'disponible')->count(),
                    'ocupados' => $espacios->filter(fn ($e) => strtolower((string) $e->estado) === 'ocupado')->count(),
                ],
            ];
        }

        $registros = Reserva::with('usuario')
            ->whereDate('fechaHora', '>=', $desde)
            ->whereDate('fechaHora', '<=', $hasta)
            ->orderByDesc('fechaHora')
            ->get();

        return [
            'registros' => $registros,
            'resumen' => [
                'total_registros' => $registros->count(),
            ],
        ];
    }
    public function historial(Request $request)
    {
        $query = Movimiento::with('pagos')
            ->whereNotNull('horaSalida')
            ->orderByDesc('horaSalida');

        if ($request->filled('placa')) {
            $query->where('placaVehiculo', 'like', '%' . strtoupper(trim($request->placa)) . '%');
        }

        if ($request->filled('desde')) {
            $query->whereDate('horaSalida', '>=', $request->desde);
        }

        if ($request->filled('hasta')) {
            $query->whereDate('horaSalida', '<=', $request->hasta);
        }

        $historial = $query->get();

        return view('parking.historial', compact('historial'));
    }
}