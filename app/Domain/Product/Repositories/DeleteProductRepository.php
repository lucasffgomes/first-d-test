<?php

namespace App\Domain\Product\Repositories;

use App\Domain\Product\Models\Product;

class DeleteProductRepository
{
    public function handle(Product $product): bool
    {
        return $product->delete();
    }
}
