<?php

namespace App\Domain\Product\Repositories\Queries;

use App\Domain\Product\Models\Product;
use Exception;

class FindProductQuery
{
    public function handle(int $id): Product
    {
        $product = Product::find($id);

        if (!$product) {
            throw new Exception('Produto não encontrado', 404);
        }

        return $product;
    }
}
