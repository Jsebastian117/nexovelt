@extends('layouts.app')

@push('estilos')
  <link rel="stylesheet" href="{{ asset('css/autenticacion.css') }}">
@endpush

@section('contenido')
  <section class="autenticacion-caja">
    <h2>Iniciar sesión</h2>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <div class="autenticacion-campo">
        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
        @error('correo')
          <p class="autenticacion-error">{{ $message }}</p>
        @enderror
      </div>

      <div class="autenticacion-campo">
        <label for="contrasena">Contraseña</label>
        <input type="password" id="contrasena" name="contrasena" required>
        @error('contrasena')
          <p class="autenticacion-error">{{ $message }}</p>
        @enderror
      </div>

      <button type="submit" class="boton-borde">Entrar</button>
    </form>

    <p class="autenticacion-enlace">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
  </section>
@endsection