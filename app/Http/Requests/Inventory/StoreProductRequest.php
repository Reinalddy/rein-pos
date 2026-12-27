<?php

namespace App\Http\Requests\Inventory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:50', Rule::unique('products', 'code')->whereNull('deleted_at')],
            'barcode' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'buyPrice' => ['required', 'integer', 'min:0'],
            'sellPrice' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minStock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['Aktif', 'Nonaktif'])],
        ];
    }
}
