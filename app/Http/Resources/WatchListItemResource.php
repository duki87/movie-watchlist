<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WatchListItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'imdb_id' => $this->imdb_id,
            'title' => $this->title,
            'year' => $this->year,
            'poster' => $this->poster,
            'plot' => $this->plot,
            'genre' => $this->genre,
            'runtime' => $this->runtime,
            'director' => $this->director,
            'writer' => $this->writer,
            'actors' => $this->actors,
            'language' => $this->language,
            'awards' => $this->awards,
            'imdb_rating' => $this->imdb_rating,
            'personal_rating' => $this->personal_rating,
            'is_favorite' => $this->is_favorite,
            'note' => $this->note,
            'status' => $this->status?->value,
        ];
    }
}
