@extends('layouts.parking')

@section('title', 'Editar Operador | Parking Master')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Editar Operador</h1>
        <p class="subtitle">Actualiza los datos de {{ $operador->nombre }}</p>
      </div>
      <a href="{{ route('operadores.index') }}" class="btn btn-edit">← Volver</a>
    </header>

    <section class="card" style="max-width: 650px;">
      <h3>Datos del Operador</h3>

      <form action="{{ route('operadores.update', $operador) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
          <label for="nombre">Nombre completo *</label>
          <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $operador->nombre) }}" required />
          @error('nombre') <small style="color:#ef4444;">{{ $message }}</small> @enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="documento">Número de documento *</label>
            <input type="number" id="documento" name="documento" value="{{ old('documento', $operador->documento) }}" required />
            @error('documento') <small style="color:#ef4444;">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label for="telefono">Teléfono (Opcional)</label>
            <input type="number" id="telefono" name="telefono" value="{{ old('telefono', $operador->telefono) }}" />
            @error('telefono') <small style="color:#ef4444;">{{ $message }}</small> @enderror
          </div>
        </div>

        <div class="form-group">
          <label for="correo">Correo electrónico *</label>
          <input type="email" id="correo" name="correo" value="{{ old('correo', $operador->correo) }}" required />
          @error('correo') <small style="color:#ef4444;">{{ $message }}</small> @enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="contrasena">Nueva contraseña (Opcional)</label>
            <input type="password" id="contrasena" name="contrasena" placeholder="Dejar vacío para no cambiar" />
            @error('contrasena') <small style="color:#ef4444;">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label for="contrasena_confirmation">Confirmar nueva contraseña</label>
            <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" placeholder="Repite la nueva contraseña" />
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Actualizar Operador</button>
      </form>
    </section>
  </main>
</div>
@endsection