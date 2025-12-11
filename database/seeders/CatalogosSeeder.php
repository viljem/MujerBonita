<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Color;
use App\Models\Talla;
use Illuminate\Database\Seeder;

class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        // Categorías
        $categorias = [
            ['nombre' => 'Vestido de Novia', 'slug' => 'novia', 'orden' => 1],
            ['nombre' => 'Vestido de XV Años', 'slug' => 'xv-anos', 'orden' => 2],
            ['nombre' => 'Vestido de Fiesta', 'slug' => 'fiesta', 'orden' => 3],
            ['nombre' => 'Vestido de Graduación', 'slug' => 'graduacion', 'orden' => 4],
            ['nombre' => 'Vestido de Gala', 'slug' => 'gala', 'orden' => 5],
            ['nombre' => 'Vestido de Coctel', 'slug' => 'coctel', 'orden' => 6],
            ['nombre' => 'Vestido de Dama de Honor', 'slug' => 'dama-honor', 'orden' => 7],
            ['nombre' => 'Vestido de Madrina', 'slug' => 'madrina', 'orden' => 8],
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }

        // Tallas
        $tallas = [
            ['nombre' => 'XS', 'descripcion' => 'Extra pequeña (0-2)', 'orden' => 1],
            ['nombre' => 'S', 'descripcion' => 'Pequeña (4-6)', 'orden' => 2],
            ['nombre' => 'M', 'descripcion' => 'Mediana (8-10)', 'orden' => 3],
            ['nombre' => 'L', 'descripcion' => 'Grande (12-14)', 'orden' => 4],
            ['nombre' => 'XL', 'descripcion' => 'Extra grande (16-18)', 'orden' => 5],
            ['nombre' => '2XL', 'descripcion' => 'Doble extra grande (20-22)', 'orden' => 6],
            ['nombre' => '3XL', 'descripcion' => 'Triple extra grande (24-26)', 'orden' => 7],
        ];

        foreach ($tallas as $talla) {
            Talla::create($talla);
        }

        // Colores
        $colores = [
            ['nombre' => 'Blanco', 'codigo_hex' => '#FFFFFF'],
            ['nombre' => 'Marfil', 'codigo_hex' => '#FFFFF0'],
            ['nombre' => 'Champagne', 'codigo_hex' => '#F7E7CE'],
            ['nombre' => 'Rosa', 'codigo_hex' => '#FFC0CB'],
            ['nombre' => 'Rosa Pastel', 'codigo_hex' => '#FFD1DC'],
            ['nombre' => 'Fucsia', 'codigo_hex' => '#FF00FF'],
            ['nombre' => 'Rojo', 'codigo_hex' => '#FF0000'],
            ['nombre' => 'Vino', 'codigo_hex' => '#722F37'],
            ['nombre' => 'Azul Rey', 'codigo_hex' => '#4169E1'],
            ['nombre' => 'Azul Marino', 'codigo_hex' => '#000080'],
            ['nombre' => 'Azul Cielo', 'codigo_hex' => '#87CEEB'],
            ['nombre' => 'Turquesa', 'codigo_hex' => '#40E0D0'],
            ['nombre' => 'Verde Esmeralda', 'codigo_hex' => '#50C878'],
            ['nombre' => 'Verde Menta', 'codigo_hex' => '#98FF98'],
            ['nombre' => 'Morado', 'codigo_hex' => '#800080'],
            ['nombre' => 'Lavanda', 'codigo_hex' => '#E6E6FA'],
            ['nombre' => 'Dorado', 'codigo_hex' => '#FFD700'],
            ['nombre' => 'Plateado', 'codigo_hex' => '#C0C0C0'],
            ['nombre' => 'Negro', 'codigo_hex' => '#000000'],
            ['nombre' => 'Nude', 'codigo_hex' => '#E3BC9A'],
            ['nombre' => 'Coral', 'codigo_hex' => '#FF7F50'],
            ['nombre' => 'Amarillo', 'codigo_hex' => '#FFFF00'],
            ['nombre' => 'Naranja', 'codigo_hex' => '#FFA500'],
        ];

        foreach ($colores as $color) {
            Color::create($color);
        }
    }
}
