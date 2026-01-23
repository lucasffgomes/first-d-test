<?php

namespace App\Domain\User\Actions;

use App\Domain\User\Repositories\RegisterUserRepository;
use App\Domain\User\Requests\RegisterUserRequest;
use App\Support\Traits\HasApiResponse;
use Illuminate\Http\JsonResponse;

class RegisterUserAction
{
    use HasApiResponse;

    public function __construct(
        protected RegisterUserRepository $repository,
    ) {}

    public function __invoke(RegisterUserRequest $request): JsonResponse
    {
        try {
            $user = $this->repository->handle($request->validated());

            return $this->successResponse($user, 'Usuário registrado com sucesso');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage().' '.$th->getCode());
        }
    }
}
