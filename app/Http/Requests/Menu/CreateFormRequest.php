<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Blank optional fields are stored as empty values: the columns are not nullable.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'parent_id' => $this->input('parent_id') ?? 0,
            'description' => $this->input('description') ?? '',
            'content' => $this->input('content') ?? '',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            // 0 means "top level"; an item cannot be its own parent.
            'parent_id' => [
                'required',
                'integer',
                Rule::when($this->input('parent_id') != 0, 'exists:menus,id'),
                Rule::notIn([$this->route('menu')?->id]),
            ],
            'description' => 'present|string',
            'content' => 'present|string',
            'active' => 'required|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter category name',
        ];
    }
}
