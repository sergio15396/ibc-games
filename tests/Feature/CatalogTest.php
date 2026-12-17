<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_the_catalogue_can_be_browsed_without_an_account(): void
    {
        $game = Game::first();

        $this->get('/categories')->assertOk();
        $this->get(route('categories.show', $game->category->slug))->assertOk()->assertSee($game->name);
        $this->get(route('games.details', [$game->category->slug, $game->slug]))
            ->assertOk()
            ->assertSee('Log in to rate this game');
    }

    public function test_guests_cannot_rate_games(): void
    {
        $this->post(route('games.rate', Game::first()->slug), ['rating' => 5])->assertRedirect('/login');
    }

    public function test_users_can_rate_a_game_and_update_their_rating(): void
    {
        $user = User::factory()->create();
        $game = Game::first();

        $this->actingAs($user)->post(route('games.rate', $game->slug), ['rating' => 2])->assertSessionHasNoErrors();
        $this->actingAs($user)->post(route('games.rate', $game->slug), ['rating' => 4])->assertSessionHasNoErrors();

        $this->assertSame([4], $game->ratings()->where('user_id', $user->id)->pluck('rating')->map(fn ($r) => (int) $r)->all());
    }

    public function test_the_demo_seeder_can_run_more_than_once(): void
    {
        $games = Game::count();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($games, Game::count());
        $this->assertSame(1, User::where('email', 'demo@ibcgames.test')->count());
    }

    public function test_profile_page_renders_with_navigation(): void
    {
        $this->actingAs(User::factory()->create())->get('/profile')->assertOk();
    }
}
