<?php

namespace Database\Factories;

use App\Models\AccessibilityCriterion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AccessibilityCriterion>
 */
class AccessibilityCriterionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['fisica', 'visual', 'auditiva', 'intelectual'];
        
        $criteriaNames = [
            'fisica' => ['Rampa de acesso', 'Elevador adaptado', 'Banheiro acessível', 'Estacionamento para PCD'],
            'visual' => ['Cardápio em braille', 'Piso tátil', 'Sinalização em alto relevo', 'Audiodescrição'],
            'auditiva' => ['Intérprete de libras', 'Ambiente silencioso', 'Legendas', 'Sinalização visual'],
            'intelectual' => ['Comunicação simplificada', 'Atendimento especializado', 'Ambiente calmo', 'Material visual'],
        ];

        $type = fake()->randomElement($types);
        $name = fake()->randomElement($criteriaNames[$type]);

        return [
            'name' => $name,
            'type' => $type,
        ];
    }

    /**
     * Factory state for a specific type.
     */
    public function ofType(string $type): static
    {
        $criteriaNames = [
            'fisica' => ['Rampa de acesso', 'Elevador adaptado', 'Banheiro acessível', 'Estacionamento para PCD'],
            'visual' => ['Cardápio em braille', 'Piso tátil', 'Sinalização em alto relevo', 'Audiodescrição'],
            'auditiva' => ['Intérprete de libras', 'Ambiente silencioso', 'Legendas', 'Sinalização visual'],
            'intelectual' => ['Comunicação simplificada', 'Atendimento especializado', 'Ambiente calmo', 'Material visual'],
        ];

        return $this->state(fn (array $attributes) => [
            'type' => $type,
            'name' => fake()->randomElement($criteriaNames[$type] ?? ['Critério genérico']),
        ]);
    }
}
