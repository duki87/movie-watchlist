<?php

namespace App\Models;

use App\Enums\WatchStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

#[Fillable(['imdb_id', 'user_id', 'title', 'year', 'poster', 'plot', 'genre', 'runtime', 'director', 'writer', 'actors', 'language', 'awards', 'imdb_rating', 'status', 'personal_rating', 'note', 'is_favorite'])]
class WatchListItem extends Model
{
    protected $casts = [
        'status' => WatchStatus::class,
        'is_favorite' => 'boolean'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
