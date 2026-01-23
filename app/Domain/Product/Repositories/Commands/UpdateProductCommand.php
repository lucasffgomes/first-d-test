<?php

namespace App\Domain\Product\Repositories\Commands;

use App\Domain\Product\Models\Product;

class UpdateProductCommand
{
    public function handle(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh();
    }
}
