<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Models\Product;
use App\Domain\Product\Repositories\DeleteProductRepository;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class DeleteProductAction
{
    use HasApiResponse;

    public function __construct(
        protected DeleteProductRepository $repository
    ) {}

    public function __invoke($id): JsonResponse
    {
        try {
            $product = Product::find($id);

            if (!$product) {
                return $this->errorResponse('Produto não encontrado', 404);
            }

            $this->repository->handle($product);

            return $this->successResponse(null, 'Produto excluído com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse('Erro ao excluir produto: ' . $th->getMessage());
        }
    }
}
