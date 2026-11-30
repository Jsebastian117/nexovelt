@extends('layouts.auth')

@section('contenido')
  <div class="auth-pagina">
    <section class="auth-caja">
      <a class="auth-logo" href="{{ route('inicio') }}">Nexovelt</a>
      <h2>Iniciar sesión</h2>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="auth-campo">
          <label for="correo">Correo</label>
          <input type="email" id="correo" name="correo" value="{{ old('correo') }}" required>
          @error('correo')
            <p class="auth-error">{{ $message }}</p>
          @enderror
        </div>

        <div class="auth-campo">
          <label for="contrasena">Contraseña</label>
          <input type="password" id="contrasena" name="contrasena" required>
          @error('contrasena')
            <p class="auth-error">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit" class="auth-boton">Entrar</button>
      </form>

      <p class="auth-enlace">¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a></p>
    </section>
  </div>
@endsection