<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'location' => [ // maybe its nice to include GeoJSON for a map?
                'type' => 'Point',
                'coordinates' => $this->coordinates
            ],
            'delivery_distance' => $this->delivery_distance,
            'distance' => $this->when($this->getAttribute('distance') !== null, $this->getAttribute('distance')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
