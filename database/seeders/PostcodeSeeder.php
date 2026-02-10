<?php

namespace Database\Seeders;

use App\Models\Postcode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostcodeSeeder extends Seeder
{
    public function run(): void
    {
        $postcodes = [
            ['postcode' => 'G2 1DY', 'latitude' => 55.8607, 'longitude' => -4.2514],// Glasgow
            ['postcode' => 'M1 1AD', 'latitude' => 53.4794, 'longitude' => -2.2453],// Manchester
            ['postcode' => 'BS1 1HT', 'latitude' => 51.4530, 'longitude' => -2.5930],// Bristol
        ];

        foreach ($postcodes as $postcode) {
            Postcode::create([
                'postcode' => $postcode['postcode'],
                'location' => DB::raw(sprintf(
                    "ST_GeomFromText('POINT(%s %s)', 4326)",
                    $postcode['latitude'],
                    $postcode['longitude'],
                )),
            ]);
        }
    }
}
