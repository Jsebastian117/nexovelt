<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Armador 2D de Setup — Nexovelt</title>
    <link rel="stylesheet" href="{{ asset('css/armador.css') }}">
</head>
<body>
    <div class="top-bar">
        <h2>Armador de Setup</h2>
        <a class="btn-volver" href="{{ route('inicio') }}">← Volver a Nexovelt</a>
    </div>

    <div class="barra-presets">
        <a class="btn-preset" href="{{ route('armador.index', ['preset' => 'oficina']) }}">Auto: Oficina / Estudio Basico (Sin GPU)</a>
        <a class="btn-preset" href="{{ route('armador.index', ['preset' => 'gaming']) }}">Auto: Gaming</a>
        <a class="btn-preset" href="{{ route('armador.index', ['preset' => 'ambas']) }}">Auto: Ambas (Estudio + Gaming)</a>
        <a class="btn-preset limpiar" href="{{ route('armador.index') }}">Limpiar</a>
    </div>

    @if (count($errores) > 0)
        <div class="error">
            <strong>No se puede armar el setup:</strong>
            <ul>
                @foreach ($errores as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @elseif ($armadoListo)
        <div class="ok">
            ¡Setup compatible y armado correctamente!
            @if ($presetActivo && isset($presets[$presetActivo]))
                Preset: <strong>{{ $presets[$presetActivo]['titulo'] }}</strong>.
            @endif
            Consumo estimado: <strong>{{ $consumo }}W</strong> ·
            Total: <strong>$ {{ number_format($precioTotal, 0, ',', '.') }}</strong>.
        </div>
    @endif

    @foreach ($avisos as $aviso)
        <div class="aviso">{{ $aviso }}</div>
    @endforeach

    <div class="contenedor">
        <form method="GET" action="{{ route('armador.index') }}" class="panel">
            <h3>1. Personaliza o ajusta piezas</h3>
            @foreach ($categorias as $clave => $titulo)
                <div class="campo">
                    <label><strong>{{ $titulo }}</strong></label>
                    <select name="{{ $clave }}" onchange="this.form.submit()">
                        <option value="">-- Seleccionar --</option>
                        @foreach ($porCategoria[$clave] ?? [] as $item)
                            <option value="{{ $item['id'] }}" {{ optional($seleccion[$clave])['id'] === $item['id'] ? 'selected' : '' }}>
                                {{ $item['nombre'] }} — $ {{ number_format($item['precio'], 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endforeach

            <button type="submit" name="armar" value="1">Validar y Armar Setup</button>
        </form>

        <div class="panel">
            <h3>2. Forma 2D del Setup</h3>
            <div class="lienzo-2d">
                {{-- Zona Monitor --}}
                <div class="zona zona-monitor">
                    @if ($seleccion['monitor'] && !empty($seleccion['monitor']['imagen']))
                        <img src="{{ asset('img/' . $seleccion['monitor']['imagen']) }}" alt="{{ $seleccion['monitor']['nombre'] }}">
                        <span>{{ $seleccion['monitor']['nombre'] }}</span>
                    @else
                        <span>Monitor: {{ $seleccion['monitor']['nombre'] ?? 'Ninguno' }}</span>
                    @endif
                </div>

                {{-- Zona Equipo Base --}}
                <div class="zona zona-base">
                    @if ($seleccion['base'] && !empty($seleccion['base']['imagen']))
                        <img src="{{ asset('img/' . $seleccion['base']['imagen']) }}" alt="{{ $seleccion['base']['nombre'] }}">
                        <span>{{ $seleccion['base']['nombre'] }}</span>
                    @else
                        <span>Base: Sin elegir</span>
                    @endif
                </div>

                {{-- Zona Escritorio --}}
                <div class="zona zona-escritorio">
                    @if ($seleccion['escritorio'] && !empty($seleccion['escritorio']['imagen']))
                        <img src="{{ asset('img/' . $seleccion['escritorio']['imagen']) }}" alt="{{ $seleccion['escritorio']['nombre'] }}">
                        <span>{{ $seleccion['escritorio']['nombre'] }}</span>
                    @else
                        <span>Escritorio: Sin elegir</span>
                    @endif
                </div>

                {{-- Zona Silla --}}
                <div class="zona zona-silla">
                    @if ($seleccion['silla'] && !empty($seleccion['silla']['imagen']))
                        <img src="{{ asset('img/' . $seleccion['silla']['imagen']) }}" alt="{{ $seleccion['silla']['nombre'] }}">
                        <span>{{ $seleccion['silla']['nombre'] }}</span>
                    @else
                        <span>Silla: Sin elegir</span>
                    @endif
                </div>

                {{-- Columna lateral: GPU, RAM y Almacenamiento --}}
                <div class="zona zona-piezas">
                    <div class="mini-pieza">
                        @if ($seleccion['gpu'] && !empty($seleccion['gpu']['imagen']))
                            <img src="{{ asset('img/' . $seleccion['gpu']['imagen']) }}" alt="{{ $seleccion['gpu']['nombre'] }}">
                        @endif
                        <span>{{ $seleccion['gpu']['nombre'] ?? 'Sin GPU' }}</span>
                    </div>

                    <div class="mini-pieza">
                        @if ($seleccion['ram'] && !empty($seleccion['ram']['imagen']))
                            <img src="{{ asset('img/' . $seleccion['ram']['imagen']) }}" alt="{{ $seleccion['ram']['nombre'] }}">
                        @endif
                        <span>{{ $seleccion['ram']['nombre'] ?? 'Sin RAM' }}</span>
                    </div>

                    <div class="mini-pieza">
                        @if ($seleccion['almacenamiento'] && !empty($seleccion['almacenamiento']['imagen']))
                            <img src="{{ asset('img/' . $seleccion['almacenamiento']['imagen']) }}" alt="{{ $seleccion['almacenamiento']['nombre'] }}">
                        @endif
                        <span>{{ $seleccion['almacenamiento']['nombre'] ?? 'Sin Disco' }}</span>
                    </div>
                </div>
            </div>

            <div class="lista-piezas">
                @foreach ($categorias as $clave => $titulo)
                    <div>
                        <strong>{{ $titulo }}:</strong>
                        {{ $seleccion[$clave]['nombre'] ?? 'Sin seleccionar' }}
                        @if ($seleccion[$clave])
                            <span style="float:right;">$ {{ number_format($seleccion[$clave]['precio'], 0, ',', '.') }}</span>
                        @endif
                    </div>
                @endforeach
                <div class="consumo-box">Consumo estimado: {{ $consumo }}W</div>
                <div class="total-box">Total del Setup: $ {{ number_format($precioTotal, 0, ',', '.') }}</div>
            </div>
        </div>
    </div>
</body>
</html>
</html>