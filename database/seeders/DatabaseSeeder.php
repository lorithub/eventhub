<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        $lorie = User::firstOrCreate(
            ['email' => 'lorie@eventhub.bj'],
            ['name' => 'Lorie', 'password' => bcrypt('password')]
        );

        $users = User::factory(8)->create();
        $allUsers = $users->push($lorie);

        $cats = collect(['Technologie', 'Culture Otaku', 'Concert & Musique', 'Atelier Pratique', 'Networking'])
            ->map(fn($nom) => Category::firstOrCreate(['nom' => $nom]));

        for ($i = 1; $i <= 12; $i++) {
            $event = Event::create([
                'user_id' => $allUsers->random()->id,
                'titre' => "Événement EventHub #$i — Cotonou",
                'description' => "Session collaborative et découverte organisée sur la plateforme EventHub.",
                'date' => now()->addDays(rand(2, 45)),
                'lieu' => fake()->randomElement(['Haie Vive', 'ESGIS Bénin', 'Fidjrossè Plage', 'Espace Culturel']),
            ]);

            $event->categories()->sync($cats->random(rand(1, 2))->pluck('id'));
            $event->participants()->sync($allUsers->random(rand(2, 5))->pluck('id'));
        }
    }
}