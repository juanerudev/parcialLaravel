<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'product_name' => ['nullable', 'string', 'max:255', Rule::unique('products', 'product_name')->ignore($this->product)],
            'product_description' => ['nullable', 'string'],
            'product_price' => ['nullable', 'numeric', 'min:10', 'max:1000'],
            'product_stock' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'product_status' => ['nullable', 'boolean']
        ];
    }
}
