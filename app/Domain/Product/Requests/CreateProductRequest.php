<?php

namespace App\Domain\Product\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255|unique:products,name',
            'description' => 'nullable|string',
            'price' => 'required|numeric|gt:0',
            'stock' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            // name
            'name.required' => 'O nome do produto é obrigatório.',
            'name.unique' => 'Já existe um produto com este nome.',
            // price
            'price.required' => 'O preço é obrigatório.',
            'price.gt' => 'O preço deve ser maior que zero.',
            // stock
            'stock.required' => 'A quantidade em estoque é obrigatória.',
            'stock.min' => 'A quantidade em estoque não pode ser negativa.',
        ];
    }
}
