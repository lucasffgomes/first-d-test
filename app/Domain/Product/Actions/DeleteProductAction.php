<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Repositories\Commands\DeleteProductCommand;
use App\Domain\Product\Repositories\Queries\FindProductQuery;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class DeleteProductAction
{
    use HasApiResponse;

    public function __construct(
        protected FindProductQuery $findProductQuery,
        protected DeleteProductCommand $deleteProductCommand
    ) {}

    public function __invoke($id): JsonResponse
    {
        try {
            $product = $this->findProductQuery->handle($id);

            $this->deleteProductCommand->handle($product);

            return $this->successResponse(null, 'Produto excluído com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao excluir produto: ' . $th->getMessage(), $th->getCode() ?: 400);
        }
    }
}
