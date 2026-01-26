<?php

namespace Tests\Unit\Domain\User\Actions;

use App\Domain\User\Actions\RegisterUserAction;
use App\Domain\User\Models\User;
use App\Domain\User\Repositories\RegisterUserRepository;
use App\Domain\User\Requests\RegisterUserRequest;
use Mockery;
use Tests\TestCase;

class RegisterUserActionTest extends TestCase
{
    public function test_it_registers_a_user_successfully()
    {
        // Arrange
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
        ];

        $request = Mockery::mock(RegisterUserRequest::class);
        $request->shouldReceive('validated')->once()->andReturn($data);

        $user = new User($data);
        $repository = Mockery::mock(RegisterUserRepository::class);
        $repository->shouldReceive('handle')->once()->with($data)->andReturn($user);

        $action = new RegisterUserAction($repository);

        // Act
        $response = $action($request);

        // Assert
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('Usuário registrado com sucesso', $response->getData()->message);
        $this->assertEquals($data['email'], $response->getData()->data->email);
    }

    public function test_it_handles_repository_exception()
    {
        // Arrange
        $data = [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
        ];

        $request = Mockery::mock(RegisterUserRequest::class);
        $request->shouldReceive('validated')->once()->andReturn($data);

        $repository = Mockery::mock(RegisterUserRepository::class);
        $repository->shouldReceive('handle')->once()->andThrow(new \Exception('Error accessing database', 500));

        $action = new RegisterUserAction($repository);

        // Act
        $response = $action($request);

        // Assert
        $this->assertEquals(400, $response->getStatusCode()); // HasApiResponse defaults to 400 or utilizes exception code if suitable (but HasApiResponse uses default 400 if code is not passed or 0)
        // Check implementation of HasApiResponse errorResponse
    }
}
