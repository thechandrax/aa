<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('currencies.names') as $code => $name) {
            Currency::query()->create([
                'name' => html_entity_decode($name),
                'code' => html_entity_decode($code),
                'symbol' => html_entity_decode(config('currencies.symbols.'.$code)),
                'is_default' => ($code == 'USD'),
            ]);
        }
    }
}
