@extends('layouts.app')

@push('estilos')
  <link rel="stylesheet" href="{{ asset('css/autenticacion.css') }}">
@endpush

@section('contenido')
  <section class="autenticacion-caja">
    <h2>Crear cuenta</h2>

    <form method="POST" action="{{ route('registro') }}">
      @csrf

      <div class="autenticacion-campo">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
        @error('nombre')
          <p class="autenticacion-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="autenticacion-campo">
        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
        @error('correo')
          <p class="autenticacion-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="autenticacion-campo">
        <label for="contrasena">Contraseña (mínimo 6 caracteres)</label>
        <input type="password" id="contrasena" name="contrasena" required>
        @error('contrasena')
          <p class="autenticacion-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="autenticacion-campo">
        <label for="contrasena_confirmation">Repite la contraseña</label>
        <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" required>
      </div>

      <button type="submit" class="boton-borde">Registrarme</button>
    </form>

    <p class="autenticacion-enlace">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
  </section>
@endsection