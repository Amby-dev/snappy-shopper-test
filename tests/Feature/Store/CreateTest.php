<?php

namespace Store;

use App\Models\Store;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class CreateTest extends TestCase
{
    public function test_a_store_can_be_created()
    {
        $this->postJson(route('store.store'), [
            'name' => 'Test store',
            'description' => 'Test store description',
            'latitude' => '57.144140',
            'longitude' => '-2.114871',
        ])
            ->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('stores', [
            'name' => 'Test store',
            'delivery_distance' => Store::DEFAULT_DELIVERY_DISTANCE,
        ]);
    }

    public function test_a_store_can_be_created_with_optional_delivery_distance()
    {
        $this->postJson(route('store.store'), [
            'name' => 'Test store',
            'description' => 'Test store description',
            'latitude' => '57.144140',
            'longitude' => '-2.114871',
            'delivery_distance' => 10,
        ])
            ->assertStatus(Response::HTTP_CREATED);

        $this->assertDatabaseHas('stores', [
            'name' => 'Test store',
            'delivery_distance' => 10,
        ]);
    }

    public function test_a_store_name_is_unique()
    {
        $storeName = 'AlreadyExists';

        Store::factory()->create([
            'name' => $storeName,
        ]);

        $this->postJson(route('store.store'), [
            'name' => $storeName,
            'description' => 'A description',
            'latitude' => '57.144140',
            'longitude' => '-2.114871',
        ])
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY);
    }
}
