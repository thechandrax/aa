<?php

namespace Database\Seeders;

use App\Models\PlatformFee;
use Illuminate\Database\Seeder;

class PlatformFeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ranges = [
            [
                'range' => [500, 1000],
                'fee' => 5,
            ],
            [
                'range' => [1000, 2000],
                'fee' => 10,
            ],
            [
                'range' => [2000, 3000],
                'fee' => 15,
            ],
            [
                'range' => [3000, 4000],
                'fee' => 20,
            ],
            [
                'range' => [4000, 5000],
                'fee' => 25,
            ],
            [
                'range' => [5000, 6000],
                'fee' => 30,
            ],
            [
                'range' => [6000, 7000],
                'fee' => 35,
            ],
            [
                'range' => [7000, 8000],
                'fee' => 40,
            ],
            [
                'range' => [8000, 9000],
                'fee' => 45,
            ],
            [
                'range' => [9000, 10000],
                'fee' => 50,
            ],
            [
                'range' => [10000, 11000],
                'fee' => 55,
            ],
            [
                'range' => [11000, 12000],
                'fee' => 60,
            ],
            [
                'range' => [12000, 13000],
                'fee' => 65,
            ],
            [
                'range' => [13000, 14000],
                'fee' => 70,
            ],
            [
                'range' => [14000, 15000],
                'fee' => 75,
            ],
        ];

        foreach ($ranges as $range) {
            PlatformFee::create([
                'starting_range' => $range['range'][0],
                'ending_range' => $range['range'][1],
                'fee' => $range['fee'],
                'fee_type' => 'sell',
            ]);
            PlatformFee::create([
                'starting_range' => $range['range'][0],
                'ending_range' => $range['range'][1],
                'fee' => $range['fee'],
                'fee_type' => 'rental',
            ]);
        }
    }
}
