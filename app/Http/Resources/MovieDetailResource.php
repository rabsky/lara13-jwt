<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MovieDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'mov_id' => $this->mov_id,
            'mov_title' => $this->mov_title,
            'mov_year' => $this->mov_year,
            'mov_time' => $this->mov_time,
            'mov_cast' => $this->cast,
            'mov_directors' => $this->directors,
            'mov_genres' => $this->genres,
            'mov_rev_ratings' => $this->mov_rev_rating,
        ];
    }
}
