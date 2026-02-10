<?php

namespace App\Http\Requests\Store;

use App\Rules\Latitude;
use App\Rules\Longitude;
use Illuminate\Foundation\Http\FormRequest;

class ShowRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'latitude' => ['required_with:longitude', 'nullable', new Latitude()],
            'longitude' => ['required_with:latitude', 'nullable', new Longitude()],
        ];
    }

    public function containsPoint(): bool
    {
        return $this->validated('latitude') && $this->validated('longitude');
    }
}
