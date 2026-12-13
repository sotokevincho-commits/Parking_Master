@extends('layouts.parking')

@section('title', 'Registrar Operador | Parking Master')

@section('content')
<div class="app-layout">
  @include('parking.partials.sidebar')

  <main class="main-content">
    <header class="topbar">
      <div>
        <h1>Registrar Operador</h1>
        <p class="subtitle">Crea una nueva cuenta de acceso para operador</p>
      </div>
      <a href="{{ route('operadores.index') }}" class="btn btn-edit">← Volver</a>
    </header>

    <section class="card" style="max-width: 650px;">
      <h3>Datos del Operador</h3>

      <form action="{{ route('operadores.store') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="nombre">Nombre completo *</label>
          <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" placeholder="Ej: Laura Gómez" required />
          @error('nombre') <small style="color:#ef4444;">{{ $message }}</small> @enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="documento">Número de documento *</label>
            <input type="number" id="documento" name="documento" value="{{ old('documento') }}" placeholder="Ej: 1020304050" required />
            @error('documento') <small style="color:#ef4444;">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label for="telefono">Teléfono (Opcional)</label>
            <input type="number" id="telefono" name="telefono" value="{{ old('telefono') }}" placeholder="Ej: 3001234567" />
            @error('telefono') <small style="color:#ef4444;">{{ $message }}</small> @enderror
          </div>
        </div>

        <div class="form-group">
          <label for="correo">Correo electrónico *</label>
          <input type="email" id="correo" name="correo" value="{{ old('correo') }}" placeholder="operador@parkingmaster.com" required />
          @error('correo') <small style="color:#ef4444;">{{ $message }}</small> @enderror
        </div>

        <div class="form-row">
          <div class="form-group">
            <label for="contrasena">Contraseña *</label>
            <input type="password" id="contrasena" name="contrasena" placeholder="Mínimo 6 caracteres" required />
            @error('contrasena') <small style="color:#ef4444;">{{ $message }}</small> @enderror
          </div>

          <div class="form-group">
            <label for="contrasena_confirmation">Confirmar contraseña *</label>
            <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" placeholder="Repite la contraseña" required />
          </div>
        </div>

        <button type="submit" class="btn btn-primary btn-full">Guardar Operador</button>
      </form>
    </section>
  </main>
</div>
@endsection