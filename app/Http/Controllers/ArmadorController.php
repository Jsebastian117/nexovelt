<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArmadorController extends Controller
{
    private function componentes(): array
    {
        return [
            // --- BASE / PC (8) ---
            ['id' => 1, 'nombre' => 'PC Oficina i3', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 250, 'color' => '#64748b', 'imagen' => 'pc_oficina_i3.jpg'],
            ['id' => 2, 'nombre' => 'PC Desarrollo i7', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => true, 'watts' => 500, 'color' => '#2563eb', 'imagen' => 'pc_desarrollo_i7.jpg'],
            ['id' => 3, 'nombre' => 'PC Gamer Ryzen 5', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => true, 'watts' => 650, 'color' => '#dc2626', 'imagen' => 'pc_gamer_ryzen5.jpg'],
            ['id' => 4, 'nombre' => 'PC Workstation Pro', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => true, 'watts' => 850, 'color' => '#7c3aed', 'imagen' => 'pc_desarrollo_i7.jpg'],
            ['id' => 5, 'nombre' => 'Portatil Basico 15.6', 'categoria' => 'base', 'tipo_equipo' => 'laptop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 65, 'color' => '#475569', 'imagen' => 'portatil_basico_156.jpg'],
            ['id' => 6, 'nombre' => 'Portatil 14 i5', 'categoria' => 'base', 'tipo_equipo' => 'laptop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 90, 'color' => '#0284c7', 'imagen' => 'portatil_14_i5.jpg'],
            ['id' => 7, 'nombre' => 'Portatil Gamer 15.6', 'categoria' => 'base', 'tipo_equipo' => 'laptop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => false, 'watts' => 180, 'color' => '#e11d48', 'imagen' => 'portatil_gamer_156.jpg'],
            ['id' => 8, 'nombre' => 'Mini PC Hogar', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 120, 'color' => '#0d9488', 'imagen' => 'pc_oficina_i3.jpg'],

            // --- RAM (6) ---
            ['id' => 9, 'nombre' => 'RAM DDR4 8GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr4', 'watts' => 5, 'color' => '#16a34a', 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 10, 'nombre' => 'RAM DDR4 16GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr4', 'watts' => 8, 'color' => '#15803d', 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 11, 'nombre' => 'RAM DDR4 32GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr4', 'watts' => 12, 'color' => '#166534', 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 12, 'nombre' => 'RAM DDR5 16GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr5', 'watts' => 10, 'color' => '#0ea5e9', 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 13, 'nombre' => 'RAM DDR5 32GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr5', 'watts' => 15, 'color' => '#0284c7', 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 14, 'nombre' => 'RAM DDR5 64GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr5', 'watts' => 20, 'color' => '#0369a1', 'imagen' => 'RAMDDR516GB.jpg'],

            // --- GPU / GRAFICA (6) ---
            ['id' => 15, 'nombre' => 'Sin GPU Dedicada', 'categoria' => 'gpu', 'es_dedicada' => false, 'watts' => 0, 'color' => '#94a3b8', 'imagen' => null],
            ['id' => 16, 'nombre' => 'GTX 1650', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 75, 'color' => '#65a30d', 'imagen' => 'rtx4060.jpg'],
            ['id' => 17, 'nombre' => 'RTX 3050', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 130, 'color' => '#22c55e', 'imagen' => 'rtx4060.jpg'],
            ['id' => 18, 'nombre' => 'RTX 4060', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 160, 'color' => '#10b981', 'imagen' => 'rtx4060.jpg'],
            ['id' => 19, 'nombre' => 'RTX 4070', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 220, 'color' => '#059669', 'imagen' => 'rtx4060.jpg'],
            ['id' => 20, 'nombre' => 'RX 7600', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 165, 'color' => '#ef4444', 'imagen' => 'rtx4060.jpg'],

            // --- ALMACENAMIENTO (4) ---
            ['id' => 21, 'nombre' => 'SSD 512GB', 'categoria' => 'almacenamiento', 'watts' => 5, 'color' => '#f59e0b', 'imagen' => 'SSD1TB.jpg'],
            ['id' => 22, 'nombre' => 'SSD 1TB', 'categoria' => 'almacenamiento', 'watts' => 6, 'color' => '#d97706', 'imagen' => 'SSD1TB.jpg'],
            ['id' => 23, 'nombre' => 'NVMe 2TB', 'categoria' => 'almacenamiento', 'watts' => 8, 'color' => '#b45309', 'imagen' => 'SSD1TB.jpg'],
            ['id' => 24, 'nombre' => 'HDD 2TB', 'categoria' => 'almacenamiento', 'watts' => 10, 'color' => '#78716c', 'imagen' => 'SSD1TB.jpg'],

            // --- MONITOR (4) ---
            ['id' => 25, 'nombre' => 'Sin Monitor Extra', 'categoria' => 'monitor', 'tamano' => 'ninguno', 'watts' => 0, 'color' => '#cbd5e1', 'imagen' => null],
            ['id' => 26, 'nombre' => 'Monitor 22 FHD', 'categoria' => 'monitor', 'tamano' => '22', 'watts' => 25, 'color' => '#334155', 'imagen' => 'monitor_22_fhd.jpg'],
            ['id' => 27, 'nombre' => 'Monitor 24 144Hz', 'categoria' => 'monitor', 'tamano' => '24', 'watts' => 35, 'color' => '#1e293b', 'imagen' => 'monitor_24_144hz.jpg'],
            ['id' => 28, 'nombre' => 'Monitor 27 4K', 'categoria' => 'monitor', 'tamano' => '27', 'watts' => 50, 'color' => '#0f172a', 'imagen' => 'monitor_27_4k.jpg'],

            // --- ESCRITORIO (2) ---
            ['id' => 29, 'nombre' => 'Escritorio Oficina 120', 'categoria' => 'escritorio', 'tamano_mesa' => 'pequeno', 'watts' => 0, 'color' => '#a16207', 'imagen' => 'escritorio_oficina_120.jpg'],
            ['id' => 30, 'nombre' => 'Escritorio Gamer', 'categoria' => 'escritorio', 'tamano_mesa' => 'grande', 'watts' => 0, 'color' => '#111827', 'imagen' => 'escritorio_oficina_120.jpg'],

            // --- SILLA (2) ---
            // Cuando agregues tu imagen de silla ergonómica en public/img/, pon su nombre aquí (ej: 'silla_ergonomica.jpg')
            ['id' => 31, 'nombre' => 'Silla Ergonomica', 'categoria' => 'silla', 'watts' => 0, 'color' => '#4b5563', 'imagen' => 'silla_gamer_reclinable.jpg'],
            ['id' => 32, 'nombre' => 'Silla Gamer Reclinable', 'categoria' => 'silla', 'watts' => 0, 'color' => '#991b1b', 'imagen' => 'silla_gamer_reclinable.jpg'],
        ];
    }

    private function presets(): array
    {
        return [
            'oficina' => [
                'titulo' => 'Oficina / Estudio Basico (Sin GPU)',
                'seleccion' => [
                    'base' => 1,
                    'ram' => 10,
                    'gpu' => 15,
                    'almacenamiento' => 21,
                    'monitor' => 26,
                    'escritorio' => 29,
                    'silla' => 31,
                ],
            ],
            'gaming' => [
                'titulo' => 'Gaming',
                'seleccion' => [
                    'base' => 3,
                    'ram' => 13,
                    'gpu' => 18,
                    'almacenamiento' => 23,
                    'monitor' => 27,
                    'escritorio' => 30,
                    'silla' => 32,
                ],
            ],
            'ambas' => [
                'titulo' => 'Ambas (Estudio/Trabajo + Gaming)',
                'seleccion' => [
                    'base' => 2,
                    'ram' => 13,
                    'gpu' => 17,
                    'almacenamiento' => 22,
                    'monitor' => 27,
                    'escritorio' => 30,
                    'silla' => 31,
                ],
            ],
        ];
    }

    private function buscarPorId(?int $id): ?array
    {
        if (!$id) {
            return null;
        }
        foreach ($this->componentes() as $item) {
            if ($item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }

    private function validar(array $seleccion): array
    {
        $errores = [];
        $avisos = [];

        $base = $seleccion['base'] ?? null;
        $ram = $seleccion['ram'] ?? null;
        $gpu = $seleccion['gpu'] ?? null;
        $monitor = $seleccion['monitor'] ?? null;
        $escritorio = $seleccion['escritorio'] ?? null;

        if ($base && $ram && $base['ram_soporte'] !== $ram['ram_tipo']) {
            $errores[] = "Incompatible: {$base['nombre']} usa " . strtoupper($base['ram_soporte']) . " y elegiste {$ram['nombre']}.";
        }

        if ($base && $gpu && !empty($gpu['es_dedicada']) && !$base['soporta_gpu_dedicada']) {
            $errores[] = "Incompatible: {$base['nombre']} no soporta tarjeta grafica dedicada ({$gpu['nombre']}).";
        }

        if ($base && $escritorio && $base['tipo_equipo'] === 'desktop' && $monitor && $monitor['tamano'] === '27' && $escritorio['tamano_mesa'] === 'pequeno') {
            $errores[] = "Incompatible: {$escritorio['nombre']} es pequeno para PC de escritorio + Monitor 27 4K.";
        }

        if ($base && $base['tipo_equipo'] === 'laptop' && $monitor && ($monitor['tamano'] ?? 'ninguno') !== 'ninguno') {
            $avisos[] = "Nota: El portatil ya incluye pantalla propia; el monitor externo se muestra como segunda pantalla.";
        }

        $consumo = ($base['watts'] ?? 0) + ($ram['watts'] ?? 0) + ($gpu['watts'] ?? 0) + ($seleccion['almacenamiento']['watts'] ?? 0) + ($monitor['watts'] ?? 0);
        if ($base && $consumo > ($base['watts'] + 220)) {
            $errores[] = "Incompatible: El consumo estimado ({$consumo}W) excede lo recomendado para {$base['nombre']}.";
        }

        return [$errores, $avisos, $consumo];
    }

    public function index(Request $request)
    {
        $todos = collect($this->componentes());
        $presets = $this->presets();
        $presetElegido = $request->query('preset');

        $ids = [
            'base' => $request->integer('base'),
            'ram' => $request->integer('ram'),
            'gpu' => $request->integer('gpu'),
            'almacenamiento' => $request->integer('almacenamiento'),
            'monitor' => $request->integer('monitor'),
            'escritorio' => $request->integer('escritorio'),
            'silla' => $request->integer('silla'),
        ];

        if ($presetElegido && isset($presets[$presetElegido]) && !$request->hasAny(array_keys($ids))) {
            $ids = $presets[$presetElegido]['seleccion'];
        }

        $categorias = [
            'base' => 'Equipo Base (PC / Portatil)',
            'ram' => 'Memoria RAM',
            'gpu' => 'Tarjeta Grafica (GPU)',
            'almacenamiento' => 'Almacenamiento',
            'monitor' => 'Monitor',
            'escritorio' => 'Escritorio',
            'silla' => 'Silla',
        ];

        $seleccion = [];
        foreach ($categorias as $clave => $titulo) {
            $seleccion[$clave] = $this->buscarPorId($ids[$clave] ?? null);
        }

        [$errores, $avisos, $consumo] = $this->validar($seleccion);

        return view('armador.index', [
            'categorias' => $categorias,
            'porCategoria' => $todos->groupBy('categoria'),
            'seleccion' => $seleccion,
            'errores' => $errores,
            'avisos' => $avisos,
            'consumo' => $consumo,
            'presets' => $presets,
            'presetActivo' => $presetElegido,
            'armadoListo' => ($request->boolean('armar') || isset($presets[$presetElegido])) && count($errores) === 0 && $seleccion['base'] !== null,
        ]);
    }
}