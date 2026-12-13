@extends('layouts.parking')

@section('title', 'Gestión de Operadores | Parking Master')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Gestión de Operadores</h1>
        <p class="subtitle">Administra las cuentas con acceso operativo al parqueadero</p>
      </div>
      <a href="{{ route('operadores.create') }}" class="btn btn-primary">+ Nuevo Operador</a>
    </header>

    @if (session('success'))
      <div class="card" style="border-left: 4px solid #22c55e; margin-bottom: 1rem; padding: 0.9rem 1.2rem;">
        {{ session('success') }}
      </div>
    @endif

    <section class="card table-section">
      <div class="card-header">
        <h3>Operadores Registrados ({{ $operadores->count() }})</h3>
      </div>

      <div class="table-responsive">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nombre</th>
              <th>Documento</th>
              <th>Correo</th>
              <th>Teléfono</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($operadores as $operador)
              <tr>
                <td><strong>#{{ $operador->idUsuario }}</strong></td>
                <td>{{ $operador->nombre }}</td>
                <td>{{ $operador->documento }}</td>
                <td>{{ $operador->correo }}</td>
                <td>{{ $operador->telefono ?? '—' }}</td>
                <td class="actions-cell">
                  <a href="{{ route('operadores.edit', $operador) }}" class="btn btn-edit">
                    Editar
                  </a>

                  <form action="{{ route('operadores.destroy', $operador) }}"
                        method="POST"
                        style="display:inline;"
                        onsubmit="return confirm('¿Eliminar la cuenta de {{ $operador->nombre }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger-outline">Eliminar</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" style="text-align:center; color:#94a3b8;">
                  No hay operadores registrados aún.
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