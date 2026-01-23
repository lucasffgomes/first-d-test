<?php

namespace App\Domain\Product\Actions;

use App\Domain\Product\Repositories\CreateProductRepository;
use App\Domain\Product\Requests\CreateProductRequest;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class CreateProductAction
{
    use HasApiResponse;

    public function __construct(
        protected CreateProductRepository $repository,
    ) {}

    public function __invoke(CreateProductRequest $request): JsonResponse
    {
        try {
            $product = $this->repository->handle($request->validated());

            return $this->successResponse($product, 'Produto cadastrado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage().' '.$th->getCode());
        }
    }
}
