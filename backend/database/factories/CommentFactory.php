<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * Pool of realistic Portuguese comment texts.
     */
    private array $bodyPool = [
        'Ótimo local! A acessibilidade é excelente e o atendimento foi muito prestativo.',
        'Fui com minha cadeira de rodas e não tive nenhuma dificuldade. Recomendo!',
        'O banheiro adaptado é espaçoso e bem equipado. Parabéns pela iniciativa.',
        'Infelizmente o elevador estava em manutenção no dia da minha visita.',
        'As rampas de acesso são bem construídas e têm inclinação adequada.',
        'O estacionamento reservado para PCDs é próximo à entrada principal, muito conveniente.',
        'O cardápio em braille disponível aqui foi uma surpresa muito positiva.',
        'Faltam corrimãos nos corredores, mas no geral é um bom espaço.',
        'A equipe foi muito solícita e me ajudou a circular pelo espaço sem problemas.',
        'O piso tátil estava em ótimo estado, facilitou muito a minha orientação.',
        'Há uma rampa de acesso lateral, porém a sinalização poderia ser mais clara.',
        'Ótima estrutura para pessoas com deficiência visual. Áudio-guia disponível.',
        'O espaço é amplo e bem iluminado, ótimo para quem tem baixa visão.',
        'Precisei de ajuda para abrir a porta de entrada, seria melhor uma porta automática.',
        'Excelente iniciativa! Todos os ambientes são acessíveis para cadeirantes.',
        'A acústica do local favorece pessoas com deficiência auditiva usando aparelho.',
        'Os funcionários foram treinados para atender PCDs, isso faz toda a diferença.',
        'O banheiro adaptado fica bem no fundo, mas está sempre limpo e equipado.',
        'Adorei a experiência! Voltarei com certeza e recomendo a todos.',
        'A calçada em frente ao estabelecimento precisa de manutenção, tem buracos.',
    ];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'   => User::factory(),
            'review_id' => Review::factory()->approved(),
            'body'      => fake()->randomElement($this->bodyPool),
        ];
    }
}
