<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Repositories\Queries\ListProductsQuery;
use App\Domain\Product\Requests\ListProductsRequest;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class ListProductsAction
{
    use HasApiResponse;

    public function __construct(
        protected ListProductsQuery $query,
    ) {}

    public function __invoke(ListProductsRequest $request): JsonResponse
    {
        try {
            $products = $this->query->handle($request->validated());

            return $this->successResponse($products, 'Produtos listados com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage().' '.$th->getCode());
        }
    }
}
