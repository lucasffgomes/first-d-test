<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Repositories\Queries\FindProductQuery;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class GetProductAction
{
    use HasApiResponse;

    public function __construct(
        protected FindProductQuery $query
    ) {}

    public function __invoke($id): JsonResponse
    {
        try {
            $product = $this->query->handle($id);

            return $this->successResponse($product, 'Produto encontrado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), $th->getCode() ?: 404);
        }
    }
}
