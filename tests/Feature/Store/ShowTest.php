<?php

namespace Store;

use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class ShowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->lat = 57.14414;
        $this->lng = -2.114871;
        $this->store = Store::factory()->create([
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $this->lat, $this->lng))
        ]);
    }

    public function test_a_store_can_be_retrieved(): void
    {
        $this->getJson(route('store.show', $this->store))
            ->assertStatus(Response::HTTP_OK)
            ->assertJson([
                'data' => [
                    'id' => $this->store->id,
                    'name' => $this->store->name,
                    'description' => $this->store->description,
                    'location' => [
                        'type' => 'Point',
                        'coordinates' => [
                            'lat' => $this->lat,
                            'lng' => $this->lng,
                        ],
                    ],
                    'delivery_distance' => $this->store->delivery_distance,
                    'created_at' => $this->store->created_at->toISOString(),
                    'updated_at' => $this->store->updated_at->toISOString(),
                ],
            ])
            ->assertJsonMissing(['distance']); // Only included when lat and lng given with the request
    }

    public function test_a_store_can_be_retrieved_with_distance(): void
    {
        $this->getJson(route('store.show', [
            $this->store,
            'latitude' => 57.0,
            'longitude' => -2.0,
        ]))
            ->assertStatus(Response::HTTP_OK)
            ->assertJson([
                'data' => [
                    'id' => $this->store->id,
                    'name' => $this->store->name,
                ],
            ])
            ->assertJsonPath('data.distance', '17.5km');
    }
}
