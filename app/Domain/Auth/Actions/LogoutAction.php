<?php

namespace App\Domain\Auth\Actions;

use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class LogoutAction
{
    use HasApiResponse;

    public function __invoke(): JsonResponse
    {
        try {
            auth('api')->logout();

            return $this->successResponse([], 'Logout realizado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage().' '.$th->getCode());
        }
    }
}
