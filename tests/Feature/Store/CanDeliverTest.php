<?php

namespace Store;

use App\Models\Postcode;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class CanDeliverTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->stores = Store::factory()->count(30)->create();
    }

    public function test_stores_cant_be_filtered_by_non_existent_postcodes(): void
    {
        $this->getJson(route('store.can-deliver', ['postcode' => 'KA7 2NE']))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_stores_can_be_filtered_by_postcode(): void
    {
        $postcode = Postcode::factory()->create();

        $this->getJson(route('store.can-deliver', ['postcode' => $postcode->postcode]))
            ->assertStatus(Response::HTTP_OK);
    }

    public function test_stores_can_be_filtered_by_lat_and_lng(): void
    {
        $this->getJson(route('store.can-deliver', [
            'latitude' => 57.0,
            'longitude' => -2.0,
        ]))
            ->assertStatus(Response::HTTP_OK);
    }

    public function test_postcode_cannot_be_combined_with_lat_and_lng(): void
    {
        $this->getJson(route('store.can-deliver', [
            'postcode' => 'KA7 2NE',
            'latitude' => 57.0,
            'longitude' => -2.0,
        ]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_latitude_requires_longitude(): void
    {
        $this->getJson(route('store.can-deliver', ['latitude' => 57.0]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_longitude_requires_latitude(): void
    {
        $this->getJson(route('store.can-deliver', ['longitude' => -2.0]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_stores_within_delivery_distance_are_returned_by_postcode(): void
    {
        $lat = 57.14414;
        $lng = -2.114871;

        $postcode = Postcode::factory()->create([
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat, $lng)),
        ]);

        $nearbyStore = Store::factory()->create([
            'name' => 'Nearby Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 0.01, $lng + 0.01)),
            'delivery_distance' => 50,
        ]);

        $farStore = Store::factory()->create([
            'name' => 'Far Away Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 5.0, $lng + 5.0)),
            'delivery_distance' => 10,
        ]);

        $response = $this->getJson(route('store.can-deliver', ['postcode' => $postcode->postcode]))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'name',
                        'description',
                        'location' => [
                            'type',
                            'coordinates',
                        ],
                        'delivery_distance',
                        'created_at',
                        'updated_at',
                    ],
                ],
            ]);

        $names = collect($response->json('data'))->pluck('name');

        $this->assertTrue($names->contains($nearbyStore->name));
        $this->assertFalse($names->contains($farStore->name));
    }

    public function test_store_with_small_delivery_distance_is_not_returned(): void
    {
        $lat = 57.14414;
        $lng = -2.114871;

        $postcode = Postcode::factory()->create([
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat, $lng)),
        ]);

        Store::factory()->create([
            'name' => 'Nearby Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 0.01, $lng + 0.01)),
            'delivery_distance' => 1,
        ]);

        $this->getJson(route('store.can-deliver', ['postcode' => $postcode->postcode]))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(0, 'data');
    }

    public function test_stores_within_delivery_distance_are_returned_by_coords(): void
    {
        $lat = 57.14414;
        $lng = -2.114871;

        $nearbyStore = Store::factory()->create([
            'name' => 'Nearby Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 0.01, $lng + 0.01)),
            'delivery_distance' => 50,
        ]);

        $farStore = Store::factory()->create([
            'name' => 'Far Away Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 5.0, $lng + 5.0)),
            'delivery_distance' => 10,
        ]);

        $response = $this->getJson(route('store.can-deliver', ['latitude' => $lat, 'longitude' => $lng]))
            ->assertStatus(Response::HTTP_OK);

        $names = collect($response->json('data'))->pluck('name');

        $this->assertTrue($names->contains($nearbyStore->name));
        $this->assertFalse($names->contains($farStore->name));
    }

    public function test_store_with_small_delivery_distance_is_not_returned_by_coords(): void
    {
        $lat = 57.14414;
        $lng = -2.114871;

        Store::factory()->create([
            'name' => 'Nearby Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 0.01, $lng + 0.01)),
            'delivery_distance' => 1,
        ]);

        $this->getJson(route('store.can-deliver', ['latitude' => $lat, 'longitude' => $lng]))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(0, 'data');
    }
}
