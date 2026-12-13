<?php

namespace App\Http\Requests\Content;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StaticPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $page = $this->route('static_page');

        return [
            'slug' => ['required', 'alpha_dash', 'max:80', Rule::unique('static_pages', 'slug')->ignore($page)],
            'title' => ['required', 'string', 'max:180'],
            'kicker' => ['nullable', 'string', 'max:120'],
            'body' => ['required', 'string'],
            'is_published' => ['sometimes', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
