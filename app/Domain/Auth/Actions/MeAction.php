<?php

namespace App\Domain\Auth\Actions;

use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class MeAction
{
    use HasApiResponse;

    public function __invoke(): JsonResponse
    {
        try {
            return $this->successResponse(auth('api')->user(), 'Dados do usuário obtidos com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage().' '.$th->getCode());
        }
    }
}
