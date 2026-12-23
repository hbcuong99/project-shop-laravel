<?php

namespace App\Http\Requests\Product;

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
            'description' => $this->input('description') ?? '',
            'content' => $this->input('content') ?? '',
            'menu_id' => $this->input('menu_id') ?? 0,
            'price' => $this->input('price') ?? 0,
            'price_sale' => $this->input('price_sale') ?? 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'present|string',
            'content' => 'present|string',
            // 0 means "no category".
            'menu_id' => ['required', 'integer', Rule::when($this->input('menu_id') != 0, 'exists:menus,id')],
            // A price of 0 is shown as "Contact us" in the shop.
            'price' => 'required|integer|min:0|max:2147483647',
            'price_sale' => ['required', 'integer', 'min:0', Rule::when($this->input('price_sale') != 0, 'lt:price')],
            'thumb' => 'required|string|max:255',
            'active' => 'required|boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter product name',
            'thumb.required' => 'Please add a photo of the product',
            'price_sale.lt' => 'The sale price must be lower than the original price',
        ];
    }
}
