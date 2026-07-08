<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MovieResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    //
    public function movies(): JsonResponse
    {
        $movies = Movie::all();
        return response()->json([
            'data' => MovieResource::collection($movies),
        ]);
    }

    public function show(int $movie_id): JsonResponse
    {
        $movie = Movie::findOrFail($movie_id);

        $cast = [];
        foreach ($movie->cast as $castMember) {
            $cast[] = [
                'act_fname' => $castMember->actor->act_fname,
                'act_lname' => $castMember->actor->act_lname,
                'role' => $castMember->role,
            ];
        }

        $genreResult = $movie->genres->pluck('gen_title');

        $genres = [];
        foreach ($genreResult as $genre) {
            $genres[] = [
                'gen_title' => $genre,
            ];
        }

        $directorsResult = $movie->directors->pluck('dir_fname','dir_lname');

        $directors = [];
        foreach ($directorsResult as $lname => $fname) {
            $directors[] = [
                'dir_fname' => $fname,
                'dir_lname' => $lname,
            ];
        }

        $ratings = $movie->ratings;

        $mov_rev_ratings = [];
        foreach($ratings as $rating){
            $mov_rev_ratings[] = [
                'reviewer' => $rating->reviewer->rev_name,
                'rating' => $rating->rev_stars,
            ];
        }

        $movieData = [
            'mov_id' => $movie->mov_id,
            'mov_title' => $movie->mov_title,
            'mov_year' => $movie->mov_year,
            'mov_time' => $movie->mov_time,
            'mov_cast' => $cast,
            'mov_directors' => $directors,
            'mov_genres' => $genres,
            'mov_rev_rating' => $mov_rev_ratings,
        ];

        return response()->json([
            "data" => new MovieResource($movieData),
        ]);
    }
}
