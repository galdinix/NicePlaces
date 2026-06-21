<?php

namespace Database\Seeders;

use App\Models\AccessibilityCriterion;
use App\Models\Comment;
use App\Models\Place;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        $admin = User::firstOrCreate(
            ['email' => 'admin@niceplaces.test'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        $user1 = User::firstOrCreate(
            ['email' => 'user1@niceplaces.test'],
            [
                'name' => 'João Silva',
                'password' => Hash::make('password'),
            ]
        );

        $user2 = User::firstOrCreate(
            ['email' => 'user2@niceplaces.test'],
            [
                'name' => 'Maria Santos',
                'password' => Hash::make('password'),
            ]
        );

        // Create accessibility criteria (8 standard criteria)
        $criteriaData = [
            ['name' => 'Rampa de acesso', 'type' => 'fisica'],
            ['name' => 'Elevador adaptado', 'type' => 'fisica'],
            ['name' => 'Banheiro acessível', 'type' => 'fisica'],
            ['name' => 'Cardápio em braille', 'type' => 'visual'],
            ['name' => 'Piso tátil', 'type' => 'visual'],
            ['name' => 'Intérprete de libras', 'type' => 'auditiva'],
            ['name' => 'Ambiente silencioso', 'type' => 'auditiva'],
            ['name' => 'Atendimento especializado', 'type' => 'intelectual'],
        ];

        $criteria = [];
        foreach ($criteriaData as $data) {
            $criteria[] = AccessibilityCriterion::firstOrCreate(
                ['name' => $data['name'], 'type' => $data['type']],
                $data
            );
        }

        // Create 10 varied places
        $placesData = [
            ['name' => 'Restaurante Sabor & Arte', 'place_type' => 'restaurante', 'latitude' => -23.5505, 'longitude' => -46.6333],
            ['name' => 'Museu de Arte Moderna', 'place_type' => 'museu', 'latitude' => -23.5489, 'longitude' => -46.6388],
            ['name' => 'Parque Ibirapuera', 'place_type' => 'parque', 'latitude' => -23.5873, 'longitude' => -46.6573],
            ['name' => 'Shopping Iguatemi', 'place_type' => 'shopping', 'latitude' => -23.5676, 'longitude' => -46.6880],
            ['name' => 'Hospital São Lucas', 'place_type' => 'hospital', 'latitude' => -23.5617, 'longitude' => -46.6563],
            ['name' => 'Café Central', 'place_type' => 'restaurante', 'latitude' => -23.5431, 'longitude' => -46.6348],
            ['name' => 'Museu do Futebol', 'place_type' => 'museu', 'latitude' => -23.5996, 'longitude' => -46.6617],
            ['name' => 'Parque Villa-Lobos', 'place_type' => 'parque', 'latitude' => -23.5447, 'longitude' => -46.7223],
            ['name' => 'Shopping Morumbi', 'place_type' => 'shopping', 'latitude' => -23.6232, 'longitude' => -46.6987],
            ['name' => 'Hospital Albert Einstein', 'place_type' => 'hospital', 'latitude' => -23.5967, 'longitude' => -46.7113],
        ];

        $places = [];
        foreach ($placesData as $data) {
            $place = Place::firstOrCreate(
                ['name' => $data['name']],
                array_merge($data, [
                    'address' => 'Avenida Paulista, ' . rand(100, 2000) . ' - São Paulo, SP',
                ])
            );
            $places[] = $place;
        }

        // Create 20+ reviews (15+ approved, distributed across places and criteria)
        $reviewsCreated = 0;
        $approvedCount = 0;

        foreach ($places as $place) {
            // Create 2-3 reviews per place
            $reviewCount = rand(2, 3);
            
            for ($i = 0; $i < $reviewCount; $i++) {
                $reviewer = $i % 2 === 0 ? $user1 : $user2;
                
                // Check if review already exists
                $existingReview = Review::where('user_id', $reviewer->id)
                    ->where('place_id', $place->id)
                    ->first();
                
                if ($existingReview) {
                    continue;
                }

                $status = $approvedCount < 15 ? 'approved' : (rand(0, 2) === 0 ? 'pending' : 'approved');
                if ($status === 'approved') {
                    $approvedCount++;
                }

                $review = Review::create([
                    'user_id' => $reviewer->id,
                    'place_id' => $place->id,
                    'rating' => rand(3, 5),
                    'comment' => $i % 2 === 0 
                        ? 'Ótimo local! A acessibilidade é excelente e o atendimento foi muito prestativo.'
                        : 'Local acessível com boas opções de mobilidade. Recomendo!',
                    'status' => $status,
                ]);

                // Attach 2-4 random criteria
                $selectedCriteria = collect($criteria)->random(rand(2, 4));
                foreach ($selectedCriteria as $criterion) {
                    $review->criteria()->attach($criterion->id, [
                        'is_present' => rand(0, 4) > 0, // 80% chance of being present
                    ]);
                }

                $reviewsCreated++;
            }
        }

        // Create 15+ comments on approved reviews
        $approvedReviews = Review::where('status', 'approved')->get();
        $commentsCreated = 0;

        foreach ($approvedReviews as $review) {
            if ($commentsCreated >= 15) {
                break;
            }

            // Add 1-2 comments per review
            $commentCount = rand(1, 2);
            
            for ($i = 0; $i < $commentCount && $commentsCreated < 15; $i++) {
                $commenter = $i % 2 === 0 ? $user1 : $user2;
                
                Comment::firstOrCreate(
                    [
                        'user_id' => $commenter->id,
                        'review_id' => $review->id,
                    ],
                    [
                        'body' => 'Concordo com sua avaliação! Também tive uma ótima experiência neste local.',
                    ]
                );
                
                $commentsCreated++;
            }
        }

        $this->command->info("✓ Dados de demonstração criados:");
        $this->command->info("  - 3 usuários (1 admin, 2 comuns)");
        $this->command->info("  - 8 critérios de acessibilidade");
        $this->command->info("  - 10 locais variados");
        $this->command->info("  - {$reviewsCreated} avaliações ({$approvedCount} aprovadas)");
        $this->command->info("  - {$commentsCreated} comentários");
        $this->command->info("\nCredenciais:");
        $this->command->info("  Admin: admin@niceplaces.test / password");
        $this->command->info("  User 1: user1@niceplaces.test / password");
        $this->command->info("  User 2: user2@niceplaces.test / password");
    }
}
