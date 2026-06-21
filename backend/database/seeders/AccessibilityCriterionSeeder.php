<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AccessibilityCriterion;

class AccessibilityCriterionSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = [
            ['name' => 'Rampa de Acesso', 'type' => 'fisica'],
            ['name' => 'Elevador', 'type' => 'fisica'],
            ['name' => 'Banheiro Adaptado', 'type' => 'fisica'],
            ['name' => 'Piso Tátil', 'type' => 'visual'],
            ['name' => 'Cardápio em Braille', 'type' => 'visual'],
            ['name' => 'Intérprete de LIBRAS', 'type' => 'auditiva'],
            ['name' => 'Ambiente Silencioso', 'type' => 'intelectual'],
            ['name' => 'Atendimento Prioritário', 'type' => 'intelectual'],
        ];

        foreach ($criteria as $criterion) {
            AccessibilityCriterion::firstOrCreate(['name' => $criterion['name']], $criterion);
        }
    }
}
