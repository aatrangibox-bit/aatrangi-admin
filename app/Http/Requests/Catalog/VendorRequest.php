<?php

namespace App\Http\Requests\Catalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $vendor = $this->route('vendor');

        return [
            'id' => [$vendor ? 'sometimes' : 'required', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('vendors', 'id')->ignore($vendor?->id, 'id')],
            'name' => ['required', 'string', 'max:160'],
            'tagline' => ['nullable', 'string', 'max:240'],
            'city' => ['nullable', 'string', 'max:80'],
            'story' => ['nullable', 'string'],
            'since' => ['nullable', 'string', 'max:40'],
            'image' => ['nullable', 'string', 'max:500'],
            'specialties' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
