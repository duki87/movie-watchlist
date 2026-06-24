<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class OmdbApiService
{
    public function findByImdbId(string $imdbId): array
    {
        $response = Http::get(
            config('services.omdb-api.url'),
            [
                'apikey' => config('services.omdb-api.key'),
                'i' => $imdbId
            ]
        );

        if(!$response->successful()){
            throw new Exception('OMDb API unavailable');
        }

        $data = $response->json();

        if(array_key_exists("Response", $data) && array_key_exists('Error', $data)) {
            throw new Exception($data['Error']);
        }

        return $data;
    }
}
