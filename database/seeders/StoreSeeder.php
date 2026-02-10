<?php

namespace Database\Seeders;

use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StoreSeeder extends Seeder
{
    public function run(): void
    {
        $stores = [
            [
                'name' => "Andy's Chilli Pizzas",
                'description' => 'Homegrown chillis on magnificent pizzas',
                'latitude' => 55.8642,
                'longitude' => -4.2518,
                'delivery_distance' => 10,
            ],
            [
                'name' => "Hollie's Harvest of Darkness",
                'description' => 'Gothic farm shop with locally sourced produce',
                'latitude' => 53.4808,
                'longitude' => -2.2426,
                'delivery_distance' => 50,
            ],
            [
                'name' => "Katie's Candles",
                'description' => 'Candles for the active lifestyle (also sells badminton supplies)',
                'latitude' => 51.4545,
                'longitude' => -2.5879,
                'delivery_distance' => 30,
            ],
        ];

        foreach ($stores as $store) {
            Store::create([
                'name' => $store['name'],
                'description' => $store['description'],
                'delivery_distance' => $store['delivery_distance'],
                'location' => DB::raw(sprintf(
                    "ST_GeomFromText('POINT(%s %s)', 4326)",
                    $store['latitude'],
                    $store['longitude'],
                )),
            ]);
        }
    }
}
