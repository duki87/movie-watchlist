<?php

namespace App\Services;

use App\DTO\AddWatchListItemDto;
use App\DTO\UpdateWatchListItemDto;
use App\Exceptions\MovieAlreadyExistsException;
use App\Models\WatchListItem;
use Exception;
use Illuminate\Support\Facades\DB;

class WatchListService
{
    public function __construct(
        private OmdbApiService $omdbApiService,
    ) {}

    public function addItem(AddWatchListItemDto $dto): WatchListItem
    {
        $movie = $this->omdbApiService->findByImdbId($dto->imdbId);
        $user = $dto->user;

        $exists = $user->watchlist()->where('imdb_id', $dto->imdbId)->exists();
        if($exists){
            throw new MovieAlreadyExistsException('Movie already exists in your watchlist!');
        }

        return DB::transaction(function () use ($movie, $user) {
            return $user->watchList()->create([
                'imdb_id' => $movie['imdbID'],
                'title' => $movie['Title'],
                'year' => $movie['Year'],
                'poster' => $movie['Poster'],
                'plot' => $movie['Plot'],
                'genre' => $movie['Genre'],
                'runtime' => $movie['Runtime'],
                'director' => $movie['Director'],
                'writer' => $movie['Writer'],
                'actors' => $movie['Actors'],
                'language' => $movie['Language'],
                'awards' => $movie['Awards'],
                'imdb_rating' => $movie['imdbRating'],
            ])->refresh();
        });
    }

    public function updateItem(WatchListItem $item, UpdateWatchListItemDto $dto)
    {
        $item->update($dto->toArray());
        return $item->refresh();
    }

    public function deleteItem(WatchListItem $watchListItem)
    {
        if($watchListItem->user_id != auth()->id()) throw new Exception("The requested watchlist item was not found.");
        $watchListItem->delete();
    }
}
