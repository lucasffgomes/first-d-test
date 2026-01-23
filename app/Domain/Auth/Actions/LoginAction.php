<?php

namespace App\Domain\Auth\Actions;

use App\Domain\Auth\Requests\LoginRequest;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class LoginAction
{
    use HasApiResponse;

    public function __invoke(LoginRequest $request): JsonResponse
    {
        try {
            $credentials = $request->validated();

            if (! $token = auth('api')->attempt($credentials)) {
                return $this->errorResponse('Credenciais inválidas', 401);
            }

            return $this->respondWithToken($token);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }

    protected function respondWithToken($token): JsonResponse
    {
        return $this->successResponse([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ], 'Login realizado com sucesso');
    }
}
