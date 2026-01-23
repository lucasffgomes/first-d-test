<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Models\Product;
use App\Domain\Product\Repositories\EditProductRepository;
use App\Domain\Product\Requests\EditProductRequest;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class EditProductAction
{
    use HasApiResponse;

    public function __construct(
        protected EditProductRepository $repository
    ) {}

    /**
     * Invoke the class instance.
     */
    public function __invoke($id, EditProductRequest $request): JsonResponse
    {
        try {
            $product = Product::find($id);

            if (! $product) {
                return $this->errorResponse('Produto não encontrado', 404);
            }

            $updatedProduct = $this->repository->handle($product, $request->validated());

            return $this->successResponse($updatedProduct, 'Produto atualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao atualizar produto: '.$th->getMessage());
        }
    }
}
