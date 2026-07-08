<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(ActorSeeder::class);
        $this->call(DirectorSeeder::class);
        $this->call(GenresSeeder::class);
        $this->call(ReviewerSeeder::class);
        $this->call(MovieSeeder::class);
        $this->call(MovieCastSeeder::class);
        $this->call(MovieDirectionSeeder::class);
        $this->call(MovieGenresSeeder::class);
        $this->call(RatingSeeder::class);

    }
}
