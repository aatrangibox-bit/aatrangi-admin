<?php

namespace App\Http\Requests\Catalog;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TaxonomyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $table = match (true) {
            $this->routeIs('categories.*') => 'categories',
            $this->routeIs('gift-persons.*') => 'gift_persons',
            $this->routeIs('occasions.*') => 'occasions',
            $this->routeIs('price-bands.*') => 'price_bands',
            default => 'categories',
        };

        $recordId = $this->route('id');

        return [
            'id' => [$this->isMethod('post') ? 'required' : 'sometimes', 'string', 'max:80', 'regex:/^[a-z0-9-]+$/', Rule::unique($table, 'id')->ignore($recordId, 'id')],
            'label' => ['required', 'string', 'max:160'],
            'emoji' => ['nullable', 'string', 'max:16'],
            'image' => ['nullable', 'string', 'max:500'],
            'blurb' => ['nullable', 'string', 'max:400'],
            'text' => ['nullable', 'string', 'max:400'],
            'featured' => ['sometimes', 'boolean'],
            'min_price' => ['nullable', 'integer', 'min:0'],
            'max_price' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
