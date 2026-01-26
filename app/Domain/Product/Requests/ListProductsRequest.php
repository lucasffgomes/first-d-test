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
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => [
                'nullable',
                'numeric',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (request()->filled('min_price') && $value < request('min_price')) {
                        $fail('O preço máximo deve ser maior ou igual ao preço mínimo.');
                    }
                },
            ],
            'min_stock' => 'nullable|integer|min:0',
            'max_stock' => [
                'nullable',
                'integer',
                'min:0',
                function ($attribute, $value, $fail) {
                    if (request()->filled('min_stock') && $value < request('min_stock')) {
                        $fail('O estoque máximo deve ser maior ou igual ao estoque mínimo.');
                    }
                },
            ],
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
