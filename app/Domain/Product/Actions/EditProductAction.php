<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Repositories\Commands\UpdateProductCommand;
use App\Domain\Product\Repositories\Queries\FindProductQuery;
use App\Domain\Product\Requests\EditProductRequest;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class EditProductAction
{
    use HasApiResponse;

    public function __construct(
        protected FindProductQuery $findProductQuery,
        protected UpdateProductCommand $updateProductCommand
    ) {}

    /**
     * Invoke the class instance.
     */
    public function __invoke($id, EditProductRequest $request): JsonResponse
    {
        try {
            $product = $this->findProductQuery->handle($id);

            $updatedProduct = $this->updateProductCommand->handle($product, $request->validated());

            return $this->successResponse($updatedProduct, 'Produto atualizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao atualizar produto: ' . $th->getMessage(), $th->getCode() ?: 400);
        }
    }
}
