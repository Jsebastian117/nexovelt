<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Nexovelt</title>
  <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
   @stack('estilos')
</head>
<body>

  <header class="barra">
    <a class="logo" href="{{ url('/') }}">Nexovelt</a>

    <nav class="menu" aria-label="Tipos de uso">
      <a href="{{ route('catalogo') }}">Todos</a>
      <a href="{{ route('catalogo', ['uso' => 'Gaming']) }}">Gaming</a>
      <a href="{{ route('catalogo', ['uso' => 'Desarrollo']) }}">Desarrollo</a>
      <a href="{{ route('catalogo', ['uso' => 'Oficina']) }}">Oficina</a>
      <a href="{{ route('catalogo', ['uso' => 'Uso normal']) }}">Uso normal</a>
    </nav>

    <div class="cuenta">
  @auth
    <span>Hola, {{ auth()->user()->nombre }}</span>
    @if(auth()->user()->esAdmin())
      <a class="boton-borde" href="{{ route('admin.productos') }}">Panel admin</a>
    @endif
    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
      @csrf
      <button type="submit" class="boton-borde">Cerrar sesión</button>
    </form>
  @else
    <a class="boton-borde" href="{{ route('login') }}">Iniciar sesión</a>
    <a class="boton-borde" href="{{ route('registro') }}">Registrarse</a>
  @endauth
</div>
  </header>

  <main>
    @yield('contenido')
  </main>

</body>
</html>