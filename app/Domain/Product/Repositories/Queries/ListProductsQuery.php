<?php

namespace App\Domain\Product\Repositories\Queries;

use App\Domain\Product\Models\Product;
use Illuminate\Pagination\LengthAwarePaginator;

class ListProductsQuery
{
    public function __construct(protected Product $model) {}

    public function handle(array $data): LengthAwarePaginator
    {
        $query = $this->model->newQuery();

        if (filled($data['search'] ?? null)) {
            $query->where(function ($q) use ($data) {
                $q->where('name', 'like', "%{$data['search']}%")
                    ->orWhere('description', 'like', "%{$data['search']}%");
            });
        }

        if (filled($data['min_price'] ?? null)) {
            $query->where('price', '>=', $data['min_price']);
        }

        if (filled($data['max_price'] ?? null)) {
            $query->where('price', '<=', $data['max_price']);
        }

        if (filled($data['min_stock'] ?? null)) {
            $query->where('stock', '>=', $data['min_stock']);
        }

        if (filled($data['max_stock'] ?? null)) {
            $query->where('stock', '<=', $data['max_stock']);
        }

        return $query->paginate($data['per_page'] ?? 15);
    }
}
