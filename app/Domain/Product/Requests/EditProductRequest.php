<?php

namespace App\Domain\Product\Requests;

use App\Support\Traits\HasApiResponse;
use Illuminate\Foundation\Http\FormRequest;

class EditProductRequest extends FormRequest
{
    use HasApiResponse;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Obtém o ID do produto da rota para validação única para ignorar o produto atual
        $productId = $this->route('id');

        return [
            'name' => 'sometimes|required|string|max:255|unique:products,name,'.$productId,
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|gt:0',
            'stock' => 'sometimes|required|integer|min:0',
        ];
    }

    protected function passedValidation()
    {
        if (empty($this->validated())) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                $this->errorResponse('Você deve fornecer pelo menos um campo para atualizar.', 422)
            );
        }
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
