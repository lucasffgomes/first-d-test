<?php

namespace App\Domain\Product\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'search' => 'nullable|string|max:255',
            'page' => 'nullable|integer|min:1',
            'per_page' => 'nullable|integer|min:1|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            // search
            'search.string' => 'O campo de busca deve ser uma string.',
            'search.max' => 'O campo de busca deve ter no máximo 255 caracteres.',
            // page
            'page.integer' => 'O campo de página deve ser um número inteiro.',
            'page.min' => 'O campo de página deve ser maior ou igual a 1.',
            // per_page
            'per_page.integer' => 'O campo de por página deve ser um número inteiro.',
            'per_page.min' => 'O campo de por página deve ser maior ou igual a 1.',
            'per_page.max' => 'O campo de por página deve ser menor ou igual a 100.',
        ];
    }
}
