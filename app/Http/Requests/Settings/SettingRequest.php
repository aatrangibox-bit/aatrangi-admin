<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'announcement' => ['required', 'string', 'max:240'],
            'tagline' => ['required', 'string', 'max:160'],
            'freeShippingAt' => ['required', 'integer', 'min:0'],
            'shippingFee' => ['required', 'integer', 'min:0'],
            'inrPerSgd' => ['required', 'integer', 'min:1'],
        ];
    }
}
