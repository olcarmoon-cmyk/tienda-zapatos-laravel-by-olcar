<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Deportivos', 'Formales', 'Casuales', 'Botas', 'Sandalias', 'Tacones', 'Escolares', 'Running'] as $nombre) {
            Categoria::firstOrCreate(['Nombre' => $nombre]);
        }
    }
}
