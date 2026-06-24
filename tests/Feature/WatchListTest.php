<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Services\OmdbApiService;

class WatchListTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_movie_to_watchlist()
    {
        $user = User::factory()->create();

        $this->mock(OmdbApiService::class, function ($mock) {

            $mock->shouldReceive('findByImdbId')
                ->once()
                ->with('tt0816692')
                ->andReturn([
                    'imdbID' => 'tt0816692',
                    'Title' => 'Interstellar',
                    'Year' => '2014',
                    'Poster' => 'poster.jpg',
                    'Plot' => 'Test plot',
                    'Genre' => 'Adventure',
                    'Runtime' => '169 min',
                    'Director' => 'Christopher Nolan',
                    'Writer' => 'Christopher Nolan',
                    'Actors' => 'Actor',
                    'Language' => 'English',
                    'Awards' => 'Oscar',
                    'imdbRating' => '8.7'
                ]);

        });


        $response = $this
            ->actingAs($user, 'sanctum')
            ->postJson('/api/watchlist', [
                'imdbId' => 'tt0816692'
            ]);
        /*
        $response->dumpHeaders();
        $response->dumpSession();
        $response->dump();
        */
        $response->assertCreated();
        $this->assertDatabaseHas('watch_list_items',[
            'user_id' => $user->id,
            'imdb_id' => 'tt0816692',
            'title' => 'Interstellar'
        ]);

    }
}
