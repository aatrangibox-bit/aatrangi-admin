<?php

namespace App\Http\Requests\Catalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'id' => [$product ? 'sometimes' : 'required', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique('products', 'id')->ignore($product?->id, 'id')],
            'name' => ['required', 'string', 'max:180'],
            'short_desc' => ['nullable', 'string', 'max:400'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'original_price' => ['required', 'integer', 'min:0'],
            'badge' => ['nullable', 'string', 'max:80'],
            'image' => ['nullable', 'string', 'max:500'],
            'vendor_id' => ['nullable', 'string', 'exists:vendors,id'],
            'gallery' => ['nullable', 'string'],
            'tags' => ['nullable', 'string'],
            'features' => ['nullable', 'string'],
            'perfect_for' => ['nullable', 'string'],
            'specs' => ['nullable', 'string'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string'],
            'for_who' => ['nullable', 'array'],
            'for_who.*' => ['string'],
            'occasions' => ['nullable', 'array'],
            'occasions.*' => ['string'],
        ];
    }

    public function messages(): array
    {
        return [
            'id.regex' => 'The find id is a lowercase slug: moon-mug.',
            'id.unique' => 'That find is already on the stall.',
        ];
    }
}
