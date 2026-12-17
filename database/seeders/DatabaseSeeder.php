<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Cuenta de demostración para probar las valoraciones en la demo pública
        $demo = User::query()->updateOrCreate(
            ['email' => 'demo@ibcgames.test'],
            ['name' => 'Demo', 'password' => bcrypt('demo1234'), 'email_verified_at' => now()],
        );

        if (\App\Models\Game::query()->exists()) {
            return; // Catálogo ya sembrado (el seeder se puede ejecutar en cada despliegue)
        }

        // Llamar al CategorySeeder
        $this->call([
            CategorySeeder::class,
            GameSeeder::class,
        ]);

        // Algunas valoraciones de ejemplo para que se vean las medias
        foreach (\App\Models\Game::query()->orderBy('id')->take(6)->get() as $i => $game) {
            \App\Models\Rating::create(['game_id' => $game->id, 'user_id' => $demo->id, 'rating' => [5, 4, 5, 3, 4, 5][$i]]);
        }
    }
}
