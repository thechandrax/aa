<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            [
                'name' => 'Jhon Dio',
                'designation' => 'CEO',
                'image' => '/assets/client/media/images/team1.png',
                'rating' => 5,
                'description' => 'Cras commodo sit amet orci in eleifend. Maecenas quis
                                    placerat neque. Duis et tincidunt arcu, at iaculis nulla.
                                    Duis sit amet lacus sit amet lorem sollicitudin pulvinar.',
            ],
            [
                'name' => 'Henry, Arthur',
                'designation' => 'Captain Skipper',
                'rating' => 5,
                'image' => '/assets/client/media/images/team2.png',
                'description' => 'Cras commodo sit amet orci in eleifend. Maecenas quis
                placerat neque. Duis et tincidunt arcu, at iaculis nulla.
                Duis sit amet lacus sit amet lorem sollicitudin pulvinar.',
            ],
            [
                'name' => 'Black, Marvin',
                'designation' => 'Captain',
                'rating' => 5,
                'image' => '/assets/client/media/images/team3.png',
                'description' => 'Cras commodo sit amet orci in eleifend. Maecenas quis
                placerat neque. Duis et tincidunt arcu, at iaculis nulla.
                Duis sit amet lacus sit amet lorem sollicitudin pulvinar.',
            ],
            [
                'name' => ' Miles, Esther',
                'designation' => 'Captain',
                'rating' => 5,
                'image' => '/assets/client/media/images/team4.png',
                'description' => 'Cras commodo sit amet orci in eleifend. Maecenas quis
                placerat neque. Duis et tincidunt arcu, at iaculis nulla.
                Duis sit amet lacus sit amet lorem sollicitudin pulvinar.',
            ],
        ];

        foreach ($teams as $team) {
            \App\Models\Testimonial::create($team);
        }
    }
}
