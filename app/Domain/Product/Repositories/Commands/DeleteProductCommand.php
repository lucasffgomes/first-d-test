<?php

namespace App\Domain\Product\Repositories\Commands;

use App\Domain\Product\Models\Product;

class DeleteProductCommand
{
    public function handle(Product $product): bool
    {
        return $product->delete();
    }
}
