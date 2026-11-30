<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Armador 2D de Setup</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f1f5f9; color: #0f172a; }
        .barra-presets { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 16px; }
        .btn-preset { display: inline-block; padding: 9px 14px; background: #1e293b; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; }
        .btn-preset:hover { background: #334155; }
        .contenedor { display: flex; gap: 20px; align-items: flex-start; flex-wrap: wrap; }
        .panel { background: #fff; padding: 16px; border-radius: 8px; flex: 1; min-width: 320px; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .lienzo-2d { position: relative; background: #e2e8f0; border: 2px solid #94a3b8; border-radius: 8px; height: 360px; overflow: hidden; }
        .zona { position: absolute; border: 1px dashed #94a3b8; border-radius: 6px; background: rgba(255,255,255,0.72); display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 4px; text-align: center; }
        .zona img { max-width: 92%; max-height: 74%; object-fit: contain; mix-blend-mode: multiply; }
        .zona span { font-size: 11px; font-weight: bold; color: #334155; margin-top: 2px; }
        .zona-monitor { top: 12px; left: 12px; width: 170px; height: 145px; }
        .zona-base { top: 12px; left: 192px; width: 165px; height: 145px; }
        .zona-escritorio { top: 168px; left: 12px; width: 185px; height: 178px; }
        .zona-silla { top: 168px; left: 207px; width: 150px; height: 178px; }
        .zona-piezas { top: 12px; right: 12px; width: 145px; height: 334px; justify-content: space-around; }
        .mini-pieza { width: 100%; height: 104px; display: flex; flex-direction: column; align-items: center; justify-content: center; border-bottom: 1px solid #e2e8f0; }
        .mini-pieza:last-child { border-bottom: none; }
        .mini-pieza img { max-width: 90%; max-height: 68px; object-fit: contain; mix-blend-mode: multiply; }
        .error { background: #fee2e2; color: #991b1b; padding: 12px; border-radius: 6px; margin-bottom: 14px; }
        .aviso { background: #fef9c3; color: #854d0e; padding: 10px 12px; border-radius: 6px; margin-bottom: 14px; font-size: 14px; }
        .ok { background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 14px; }
        select, button { padding: 8px; margin-top: 4px; width: 100%; border-radius: 6px; border: 1px solid #cbd5e1; }
        button { background: #2563eb; color: #fff; border: none; font-weight: bold; cursor: pointer; margin-top: 8px; }
        button:hover { background: #1d4ed8; }
        .campo { margin-bottom: 12px; }
        .lista-piezas { margin-top: 12px; font-size: 14px; }
        .lista-piezas div { padding: 4px 0; border-bottom: 1px dashed #e2e8f0; }
    </style>
</head>
<body>
    <h2>Armador 2D de Setup (32 componentes)</h2>

    <div class="barra-presets">
        <a class="btn-preset" href="{{ route('armador.index', ['preset' => 'oficina']) }}">Auto: Oficina / Estudio Basico (Sin GPU)</a>
        <a class="btn-preset" href="{{ route('armador.index', ['preset' => 'gaming']) }}">Auto: Gaming</a>
        <a class="btn-preset" href="{{ route('armador.index', ['preset' => 'ambas']) }}">Auto: Ambas (Estudio + Gaming)</a>
        <a class="btn-preset" href="{{ route('armador.index') }}" style="background:#64748b;">Limpiar</a>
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
            Consumo estimado: <strong>{{ $consumo }}W</strong>.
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
                                {{ $item['nombre'] }}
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
                        <img src="{{ asset('img/armador/' . $seleccion['monitor']['imagen']) }}" alt="{{ $seleccion['monitor']['nombre'] }}">
                        <span>{{ $seleccion['monitor']['nombre'] }}</span>
                    @else
                        <span>Monitor: {{ $seleccion['monitor']['nombre'] ?? 'Ninguno' }}</span>
                    @endif
                </div>

                {{-- Zona Equipo Base --}}
                <div class="zona zona-base">
                    @if ($seleccion['base'] && !empty($seleccion['base']['imagen']))
                        <img src="{{ asset('img/armador/' . $seleccion['base']['imagen']) }}" alt="{{ $seleccion['base']['nombre'] }}">
                        <span>{{ $seleccion['base']['nombre'] }}</span>
                    @else
                        <span>Base: Sin elegir</span>
                    @endif
                </div>

                {{-- Zona Escritorio --}}
                <div class="zona zona-escritorio">
                    @if ($seleccion['escritorio'] && !empty($seleccion['escritorio']['imagen']))
                        <img src="{{ asset('img/armador/' . $seleccion['escritorio']['imagen']) }}" alt="{{ $seleccion['escritorio']['nombre'] }}">
                        <span>{{ $seleccion['escritorio']['nombre'] }}</span>
                    @else
                        <span>Escritorio: Sin elegir</span>
                    @endif
                </div>

                {{-- Zona Silla --}}
                <div class="zona zona-silla">
                    @if ($seleccion['silla'] && !empty($seleccion['silla']['imagen']))
                        <img src="{{ asset('img/armador/' . $seleccion['silla']['imagen']) }}" alt="{{ $seleccion['silla']['nombre'] }}">
                        <span>{{ $seleccion['silla']['nombre'] }}</span>
                    @else
                        <span>Silla: Sin elegir</span>
                    @endif
                </div>

                {{-- Columna lateral: GPU, RAM y Almacenamiento --}}
                <div class="zona zona-piezas">
                    <div class="mini-pieza">
                        @if ($seleccion['gpu'] && !empty($seleccion['gpu']['imagen']))
                            <img src="{{ asset('img/armador/' . $seleccion['gpu']['imagen']) }}" alt="{{ $seleccion['gpu']['nombre'] }}">
                        @endif
                        <span>{{ $seleccion['gpu']['nombre'] ?? 'Sin GPU' }}</span>
                    </div>

                    <div class="mini-pieza">
                        @if ($seleccion['ram'] && !empty($seleccion['ram']['imagen']))
                            <img src="{{ asset('img/armador/' . $seleccion['ram']['imagen']) }}" alt="{{ $seleccion['ram']['nombre'] }}">
                        @endif
                        <span>{{ $seleccion['ram']['nombre'] ?? 'Sin RAM' }}</span>
                    </div>

                    <div class="mini-pieza">
                        @if ($seleccion['almacenamiento'] && !empty($seleccion['almacenamiento']['imagen']))
                            <img src="{{ asset('img/armador/' . $seleccion['almacenamiento']['imagen']) }}" alt="{{ $seleccion['almacenamiento']['nombre'] }}">
                        @endif
                        <span>{{ $seleccion['almacenamiento']['nombre'] ?? 'Sin Disco' }}</span>
                    </div>
                </div>
            </div>

            <div class="lista-piezas">
                @foreach ($categorias as $clave => $titulo)
                    <div><strong>{{ $titulo }}:</strong> {{ $seleccion[$clave]['nombre'] ?? 'Sin seleccionar' }}</div>
                @endforeach
                <div style="margin-top:8px;"><strong>Consumo estimado:</strong> {{ $consumo }}W</div>
            </div>
        </div>
    </div>
</body>
</html>f