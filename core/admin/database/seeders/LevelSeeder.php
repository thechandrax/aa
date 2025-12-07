<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $levels = [
            [
                'title' => 'level 1',
                'slug' => 'level-1',
            ],
            [
                'title' => 'level 2',
                'slug' => 'level-2',
            ],
            [
                'title' => 'level 3',
                'slug' => 'level-3',
            ],
            [
                'title' => 'level 4',
                'slug' => 'level-4',
            ],
            [
                'title' => 'level 5',
                'slug' => 'level-5',
            ],
            [
                'title' => 'level 6',
                'slug' => 'level-6',
            ],
            [
                'title' => 'level 7',
                'slug' => 'level-7',
            ],
            [
                'title' => 'level 8',
                'slug' => 'level-8',
            ],
            [
                'title' => 'level 9',
                'slug' => 'level-9',
            ],
            [
                'title' => 'level 10',
                'slug' => 'level-10',
            ],
        ];

        foreach ($levels as $level) {
            \App\Models\Level::create($level);
        }
    }
}
