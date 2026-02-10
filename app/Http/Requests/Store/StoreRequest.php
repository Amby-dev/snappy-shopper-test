<?php

namespace App\Http\Requests\Store;

use App\Models\Store;
use App\Rules\Latitude;
use App\Rules\Longitude;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', 'min:3', 'unique:stores,name'],
            'description' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['required', new Latitude()],
            'longitude' => ['required', new Longitude()],
            'delivery_distance' => ['nullable', 'integer', 'min:10', 'max:100'],
        ];
    }

    public function store(): Store
    {
        return Store::createFromRequest($this);
    }
}
