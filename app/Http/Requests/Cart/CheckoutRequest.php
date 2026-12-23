<?php

namespace App\Http\Requests\Cart;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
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
            'phone' => ['required', 'string', 'max:20', 'regex:/^\+?[0-9 ().-]{8,}$/'],
            'address' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'content' => 'nullable|string|max:2000',
        ];
    }
}
