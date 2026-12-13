<?php

namespace App\Http\Requests\Content;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmailTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $template = $this->route('email_template');

        return [
            'slug' => ['required', 'alpha_dash', 'max:80', Rule::unique('email_templates', 'slug')->ignore($template)],
            'name' => ['required', 'string', 'max:160'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
