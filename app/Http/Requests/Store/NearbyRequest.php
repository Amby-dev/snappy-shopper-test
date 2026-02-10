<?php

namespace App\Http\Requests\Store;

use App\Models\Postcode;
use App\Rules\Latitude;
use App\Rules\Longitude;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class NearbyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'postcode' => ['required_without:latitude', 'string', 'prohibits:latitude,longitude', 'exists:postcodes,postcode'],
            'latitude' => ['required_without:postcode', new Latitude()],
            'longitude' => ['required_with:latitude', new Longitude()],
            'radius' => ['nullable', 'integer', 'min:1', 'max:100'],
        ];
    }

    public function containsPoint(): bool
    {
        return $this->validated('latitude') && $this->validated('longitude');
    }

    public function containsPostcode(): bool
    {
        return (bool) $this->validated('postcode');
    }

    public function getLocation()
    {
        if ($this->containsPostcode()) {
            return $this->getPostcodeLocation();
        }

        if ($this->containsPoint()) {
            return $this->getPointLocation();
        }

        return null;
    }

    public function getPostcodeLocation()
    {
        return Postcode::query()
            ->select(['location'])
            ->where('postcode', $this->validated('postcode'))
            ->first()
            ->location;
    }

    private function getPointLocation()
    {
        return DB::selectOne(
            'SELECT ST_GeomFromText(?, 4326) as location',
            [sprintf('POINT(%s %s)', $this->validated('latitude'), $this->validated('longitude'))],
        )->location;
    }
}
