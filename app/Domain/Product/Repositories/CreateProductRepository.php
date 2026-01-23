<?php

namespace App\Domain\Product\Repositories;

use App\Domain\Product\Models\Product;

class CreateProductRepository
{
    public function __construct(protected Product $model) {}

    public function handle(array $data): Product
    {
        return $this->model->create($data);
    }
}
