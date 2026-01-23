<?php

namespace App\Domain\User\Repositories;

use App\Domain\User\Models\User;

class RegisterUserRepository
{
    public function __construct(protected User $model) {}

    public function handle(array $data): User
    {
        $hashedPassword = bcrypt($data['password']);
        $data['password'] = $hashedPassword;

        return $this->model->create($data);
    }
}
