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
            $query->where('name', 'like', "%{$data['search']}%")
                  ->orWhere('description', 'like', "%{$data['search']}%");
        }

        return $query->paginate($data['per_page'] ?? 15);
    }
}
