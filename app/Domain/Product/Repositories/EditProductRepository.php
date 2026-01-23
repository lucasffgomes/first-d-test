<?php

namespace App\Domain\Product\Repositories;

use App\Domain\Product\Models\Product;

class EditProductRepository
{
    public function handle(Product $product, array $data): Product
    {
        $product->update($data);
        return $product->refresh();
    }
}
