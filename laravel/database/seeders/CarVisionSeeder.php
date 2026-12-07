<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CarVisionSeeder extends Seeder
{
    public function run(): void
    {
        // Catálogo de classes (v1) — conforme seção 6.3 da proposta
        foreach ([
            ['native_vegetation', 'Vegetação nativa', '#2e7d32'],
            ['agriculture', 'Agricultura', '#f9a825'],
            ['pasture', 'Pastagem', '#aed581'],
            ['bare_soil', 'Solo exposto', '#a1887f'],
            ['urban', 'Área urbana ou construída', '#e53935'],
            ['water', "Corpos d'água", '#1e88e5'],
        ] as [$code, $name, $color]) {
            DB::table('cv_land_cover_classes')->updateOrInsert(
                ['code' => $code],
                ['id' => (string) Str::uuid(), 'name' => $name, 'color' => $color, 'catalog_version' => 'v1', 'created_at' => now(), 'updated_at' => now()]
            );
        }

        // Projeto piloto (Ceará) com região de demonstração próxima a Quixadá
        $pid = (string) Str::uuid();
        DB::table('cv_projects')->insert(['id' => $pid, 'name' => 'Piloto Ceará', 'description' => 'MVP CAR Vision', 'created_at' => now(), 'updated_at' => now()]);
        DB::insert(
            "INSERT INTO cv_regions (id, project_id, name, geom, created_at, updated_at)
             VALUES (?, ?, 'Região piloto - Quixadá', ST_Multi(ST_MakeEnvelope(-39.10, -5.05, -38.95, -4.92, 4326)), now(), now())",
            [(string) Str::uuid(), $pid]
        );
    }
}
