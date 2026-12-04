<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ArmadorController extends Controller
{
    private function preciosDesdeBD(): array
    {
        // Trae los precios reales sembrados por CatalogoSeeder desde la tabla 'producto'
        try {
            return DB::table('producto')->pluck('precio', 'nombre')->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    private function componentes(): array
    {
        $bd = $this->preciosDesdeBD();

        return [
            // --- BASE / PC (8) ---
            ['id' => 1, 'nombre' => 'PC Oficina i3', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 250, 'precio' => (int) ($bd['PC de oficina Core i3'] ?? 1600000), 'imagen' => 'pc_oficina_i3.jpg'],
            ['id' => 2, 'nombre' => 'PC Desarrollo i7', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => true, 'watts' => 500, 'precio' => (int) ($bd['PC para desarrollo Core i7'] ?? 3800000), 'imagen' => 'pc_desarrollo_i7.jpg'],
            ['id' => 3, 'nombre' => 'PC Gamer Ryzen 5', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => true, 'watts' => 650, 'precio' => (int) ($bd['PC gamer Ryzen 5'] ?? 3200000), 'imagen' => 'pc_gamer_ryzen5.jpg'],
            ['id' => 4, 'nombre' => 'PC Workstation Pro', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => true, 'watts' => 850, 'precio' => 4900000, 'imagen' => 'pc_desarrollo_i7.jpg'],
            ['id' => 5, 'nombre' => 'Portatil Basico 15.6', 'categoria' => 'base', 'tipo_equipo' => 'laptop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 65, 'precio' => (int) ($bd['Portátil básico 15.6 pulgadas'] ?? 1500000), 'imagen' => 'portatil_basico_156.jpg'],
            ['id' => 6, 'nombre' => 'Portatil 14 i5', 'categoria' => 'base', 'tipo_equipo' => 'laptop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 90, 'precio' => (int) ($bd['Portátil 14 pulgadas Core i5'] ?? 2400000), 'imagen' => 'portatil_14_i5.jpg'],
            ['id' => 7, 'nombre' => 'Portatil Gamer 15.6', 'categoria' => 'base', 'tipo_equipo' => 'laptop', 'ram_soporte' => 'ddr5', 'soporta_gpu_dedicada' => false, 'watts' => 180, 'precio' => (int) ($bd['Portátil gamer 15.6 pulgadas'] ?? 4200000), 'imagen' => 'portatil_gamer_156.jpg'],
            ['id' => 8, 'nombre' => 'Mini PC Hogar', 'categoria' => 'base', 'tipo_equipo' => 'desktop', 'ram_soporte' => 'ddr4', 'soporta_gpu_dedicada' => false, 'watts' => 120, 'precio' => 1350000, 'imagen' => 'pc_oficina_i3.jpg'],

            // --- RAM (6) ---
            ['id' => 9, 'nombre' => 'RAM DDR4 8GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr4', 'watts' => 5, 'precio' => 120000, 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 10, 'nombre' => 'RAM DDR4 16GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr4', 'watts' => 8, 'precio' => 210000, 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 11, 'nombre' => 'RAM DDR4 32GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr4', 'watts' => 12, 'precio' => 390000, 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 12, 'nombre' => 'RAM DDR5 16GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr5', 'watts' => 10, 'precio' => (int) ($bd['Memoria RAM DDR5 16 GB'] ?? 280000), 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 13, 'nombre' => 'RAM DDR5 32GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr5', 'watts' => 15, 'precio' => (int) (($bd['Memoria RAM DDR5 16 GB'] ?? 280000) * 2), 'imagen' => 'RAMDDR516GB.jpg'],
            ['id' => 14, 'nombre' => 'RAM DDR5 64GB', 'categoria' => 'ram', 'ram_tipo' => 'ddr5', 'watts' => 20, 'precio' => (int) (($bd['Memoria RAM DDR5 16 GB'] ?? 280000) * 4), 'imagen' => 'RAMDDR516GB.jpg'],

            // --- GPU / GRAFICA (6) ---
            ['id' => 15, 'nombre' => 'Sin GPU Dedicada', 'categoria' => 'gpu', 'es_dedicada' => false, 'watts' => 0, 'precio' => 0, 'imagen' => null],
            ['id' => 16, 'nombre' => 'GTX 1650', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 75, 'precio' => 780000, 'imagen' => 'rtx4060.jpg'],
            ['id' => 17, 'nombre' => 'RTX 3050', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 130, 'precio' => 1120000, 'imagen' => 'rtx4060.jpg'],
            ['id' => 18, 'nombre' => 'RTX 4060', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 160, 'precio' => (int) ($bd['Tarjeta gráfica RTX 4060 8 GB'] ?? 1450000), 'imagen' => 'rtx4060.jpg'],
            ['id' => 19, 'nombre' => 'RTX 4070', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 220, 'precio' => 2650000, 'imagen' => 'rtx4060.jpg'],
            ['id' => 20, 'nombre' => 'RX 7600', 'categoria' => 'gpu', 'es_dedicada' => true, 'watts' => 165, 'precio' => 1320000, 'imagen' => 'rtx4060.jpg'],

            // --- ALMACENAMIENTO (4) ---
            ['id' => 21, 'nombre' => 'SSD 512GB', 'categoria' => 'almacenamiento', 'watts' => 5, 'precio' => 190000, 'imagen' => 'SSD1TB.jpg'],
            ['id' => 22, 'nombre' => 'SSD 1TB', 'categoria' => 'almacenamiento', 'watts' => 6, 'precio' => (int) ($bd['SSD 1 TB'] ?? 320000), 'imagen' => 'SSD1TB.jpg'],
            ['id' => 23, 'nombre' => 'NVMe 2TB', 'categoria' => 'almacenamiento', 'watts' => 8, 'precio' => 580000, 'imagen' => 'SSD1TB.jpg'],
            ['id' => 24, 'nombre' => 'HDD 2TB', 'categoria' => 'almacenamiento', 'watts' => 10, 'precio' => 260000, 'imagen' => 'SSD1TB.jpg'],

            // --- MONITOR (4) ---
            ['id' => 25, 'nombre' => 'Sin Monitor Extra', 'categoria' => 'monitor', 'tamano' => 'ninguno', 'watts' => 0, 'precio' => 0, 'imagen' => null],
            ['id' => 26, 'nombre' => 'Monitor 22 FHD', 'categoria' => 'monitor', 'tamano' => '22', 'watts' => 25, 'precio' => (int) ($bd['Monitor 22 pulgadas Full HD'] ?? 480000), 'imagen' => 'monitor_22_fhd.jpg'],
            ['id' => 27, 'nombre' => 'Monitor 24 144Hz', 'categoria' => 'monitor', 'tamano' => '24', 'watts' => 35, 'precio' => (int) ($bd['Monitor 24 pulgadas 144 Hz'] ?? 750000), 'imagen' => 'monitor_24_144hz.jpg'],
            ['id' => 28, 'nombre' => 'Monitor 27 4K', 'categoria' => 'monitor', 'tamano' => '27', 'watts' => 50, 'precio' => (int) ($bd['Monitor 27 pulgadas 4K'] ?? 1300000), 'imagen' => 'monitor_27_4k.jpg'],

            // --- ESCRITORIO ---
            ['id' => 29, 'nombre' => 'Escritorio Oficina 120', 'categoria' => 'escritorio', 'tamano_mesa' => 'pequeno', 'watts' => 0, 'precio' => (int) ($bd['Escritorio de oficina 120 cm'] ?? 380000), 'imagen' => 'escritorio_oficina_120.jpg'],
            ['id' => 30, 'nombre' => 'Escritorio Gamer', 'categoria' => 'escritorio', 'tamano_mesa' => 'grande', 'watts' => 0, 'precio' => (int) ($bd['Escritorio gamer con soporte'] ?? 480000), 'imagen' => 'escritorio_gamer.jpg'],

            // --- SILLA ---
            ['id' => 31, 'nombre' => 'Silla Ergonomica', 'categoria' => 'silla', 'watts' => 0, 'precio' => (int) ($bd['Silla ergonómica de oficina'] ?? 520000), 'imagen' => 'silla_ergonomica.jpg'],
            ['id' => 32, 'nombre' => 'Silla Gamer Reclinable', 'categoria' => 'silla', 'watts' => 0, 'precio' => (int) ($bd['Silla gamer reclinable'] ?? 650000), 'imagen' => 'silla_gamer_reclinable.jpg'],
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

        $precioTotal = 0;
        foreach ($seleccion as $pieza) {
            $precioTotal += $pieza['precio'] ?? 0;
        }

        return [$errores, $avisos, $consumo, $precioTotal];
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

        [$errores, $avisos, $consumo, $precioTotal] = $this->validar($seleccion);

        return view('armador.index', [
            'categorias' => $categorias,
            'porCategoria' => $todos->groupBy('categoria'),
            'seleccion' => $seleccion,
            'errores' => $errores,
            'avisos' => $avisos,
            'consumo' => $consumo,
            'precioTotal' => $precioTotal,
            'presets' => $presets,
            'presetActivo' => $presetElegido,
            'armadoListo' => ($request->boolean('armar') || isset($presets[$presetElegido])) && count($errores) === 0 && $seleccion['base'] !== null,
        ]);
    }
}