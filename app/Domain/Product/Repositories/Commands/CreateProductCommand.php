<?php

namespace App\Domain\Product\Repositories\Commands;

use App\Domain\Product\Models\Product;

class CreateProductCommand
{
    public function __construct(protected Product $model) {}

    public function handle(array $data): Product
    {
        return $this->model->create($data);
    }
}
