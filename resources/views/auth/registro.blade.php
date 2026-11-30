@extends('layouts.auth')

@section('contenido')
  <div class="auth-pagina">
    <section class="auth-caja">
      <a class="auth-logo" href="{{ route('inicio') }}">Nexovelt</a>
      <h2>Crear cuenta</h2>

      <form method="POST" action="{{ route('registro') }}">
        @csrf

        <div class="auth-campo">
          <label for="nombre">Nombre</label>
          <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
          @error('nombre')
            <p class="auth-error">{{ $message }}</p>
          @enderror
        </div>

        <div class="auth-campo">
          <label for="correo">Correo</label>
          <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
          @error('correo')
            <p class="auth-error">{{ $message }}</p>
          @enderror
        </div>

        <div class="auth-campo">
          <label for="contrasena">Contraseña (mínimo 6 caracteres)</label>
          <input type="password" id="contrasena" name="contrasena" required>
          @error('contrasena')
            <p class="auth-error">{{ $message }}</p>
          @enderror
        </div>

        <div class="auth-campo">
          <label for="contrasena_confirmation">Repite la contraseña</label>
          <input type="password" id="contrasena_confirmation" name="contrasena_confirmation" required>
          @error('contrasena_confirmation')
            <p class="auth-error">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit" class="auth-boton">Registrarme</button>
      </form>

      <p class="auth-enlace">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
    </section>
  </div>
@endsection