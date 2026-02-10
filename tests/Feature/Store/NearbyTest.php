<?php

namespace Store;

use App\Models\Postcode;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class NearbyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->stores = Store::factory()->count(30)->create();
    }

    public function test_stores_cant_be_filtered_by_non_existent_postcodes(): void
    {
        $this->getJson(route('store.nearby', ['postcode' => 'KA7 2NE']))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_stores_can_be_filtered_by_postcode(): void
    {
        $postcode = Postcode::factory()->create();

        $this->getJson(route('store.nearby', ['postcode' => $postcode->postcode]))
            ->assertStatus(Response::HTTP_OK);
    }

    public function test_stores_can_be_filtered_by_lat_and_lng(): void
    {
        $this->getJson(route('store.nearby', [
            'latitude' => 57.0,
            'longitude' => -2.0,
        ]))
            ->assertStatus(Response::HTTP_OK);
    }

    public function test_postcode_cannot_be_combined_with_lat_and_lng(): void
    {
        $this->getJson(route('store.nearby', [
            'postcode' => 'KA7 2NE',
            'latitude' => 57.0,
            'longitude' => -2.0,
        ]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_latitude_requires_longitude(): void
    {
        $this->getJson(route('store.nearby', ['latitude' => 57.0]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_longitude_requires_latitude(): void
    {
        $this->getJson(route('store.nearby', ['longitude' => -2.0]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function test_stores_within_radius_are_returned(): void
    {
        $lat = 57.14414;
        $lng = -2.114871;

        $nearbyStore = Store::factory()->create([
            'name' => 'Nearby Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 0.01, $lng + 0.01)),
        ]);

        // +0.5 =~ 50km away
        $farStore = Store::factory()->create([
            'name' => 'Far Away Store',
            'location' => DB::raw(sprintf("ST_GeomFromText('POINT(%s %s)', 4326)", $lat + 0.5, $lng + 0.5)),
        ]);

        $response = $this->getJson(route('store.nearby', [
            'latitude' => $lat,
            'longitude' => $lng,
            'radius' => 5,
        ]))
            ->assertStatus(Response::HTTP_OK);

        $names = collect($response->json('data'))->pluck('name');

        $this->assertTrue($names->contains($nearbyStore->name));
        $this->assertFalse($names->contains($farStore->name));

        $this->getJson(route('store.nearby', [
            'latitude' => $lat,
            'longitude' => $lng,
            'radius' => 1,
        ]))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(0, 'data');

        $this->getJson(route('store.nearby', [
            'latitude' => $lat,
            'longitude' => $lng,
            'radius' => 100,
        ]))
            ->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(2, 'data');
    }
}
