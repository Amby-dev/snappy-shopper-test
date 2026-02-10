<?php

namespace App\Models;

use App\Http\Requests\Store\StoreRequest;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Store extends Model
{
    use HasFactory;
    use HasTimestamps;
    use SoftDeletes;

    protected $fillable = [
        'delivery_distance',
        'description',
        'name',
        'location',
    ];

    public const int DEFAULT_DELIVERY_DISTANCE = 50;

    public function getCoordinatesAttribute(): ?array
    {
        $point = DB::table('stores')
            ->selectRaw('ST_X(location) as lat, ST_Y(location) as lng')
            ->where('id', $this->id)
            ->first();

        return $point ? [
            'lat' => (float) $point->lat,
            'lng' => (float) $point->lng,
        ] : null;
    }

    public function scopeByDistance($query, $location)
    {
        return $query
            ->selectRaw('*, ST_Distance_Sphere(location, ?) as distance', [$location])
            ->orderBy('distance');
    }

    public function calculateDistanceTo(float $latitude, float $longitude): void
    {
        $result = DB::selectOne(
            'SELECT ST_Distance_Sphere(location, ST_GeomFromText(?, 4326)) as distance FROM stores WHERE id = ?',
            [sprintf('POINT(%s %s)', $latitude, $longitude), $this->id],
        );

        $km = number_format(round($result->distance) / 1000, 1) . 'km';

        $this->setAttribute('distance', $km);
    }

    public static function createFromRequest(StoreRequest $request): static
    {
        return static::create([
            'name' => $request->validated('name'),
            'description' => $request->validated('description'),
            'delivery_distance' => $request->validated(
                'delivery_distance',
                self::DEFAULT_DELIVERY_DISTANCE
            ),
            'location' => DB::raw(sprintf(
                "ST_SRID(POINT(%F, %F), 4326)",
                $request->validated('longitude'),
                $request->validated('latitude'),
            )),
        ]);
    }
}
