<?php

namespace App\Http\Requests\Slider;

use Illuminate\Foundation\Http\FormRequest;

class CreateFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            // An absolute http(s) address or a path on this site.
            'url' => ['required', 'string', 'max:255', 'regex:~^(https?://|/)~i'],
            'thumb' => 'required|string|max:255',
            'sort_by' => 'required|integer|min:0',
            'active' => 'required|boolean',
        ];
    }
}
