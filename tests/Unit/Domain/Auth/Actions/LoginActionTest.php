<?php

namespace Tests\Unit\Domain\Auth\Actions;

use App\Domain\Auth\Actions\LoginAction;
use App\Domain\Auth\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class LoginActionTest extends TestCase
{
    /**
     * Teste: Deve retornar um token quando as credenciais forem válidas.
     */
    public function test_it_should_return_token_when_credentials_are_valid()
    {
        $requestMock = \Mockery::mock(LoginRequest::class);
        $requestMock->shouldReceive('validated')
            ->once()
            ->andReturn(['email' => 'teste@email.com', 'password' => 'senha123']); // E retorne esses dados

        // Simulamos o comportamento do Guard 'api' do Laravel
        Auth::shouldReceive('guard')
            ->with('api')
            ->andReturnSelf(); // Retorna o próprio mock para encadear chamadas

        // Simulamos que a tentativa de login (attempt) terá SUCESSO e retornará um token 'token_falso_123'
        Auth::shouldReceive('attempt')
            ->with(['email' => 'teste@email.com', 'password' => 'senha123'])
            ->once()
            ->andReturn('token_falso_123');

        // Simulamos a fábrica de tokens para pegar o tempo de vida (TTL) do token
        Auth::shouldReceive('factory->getTTL')
            ->andReturn(60);

        $action = new LoginAction();

        $response = $action($requestMock);

        $this->assertEquals(200, $response->getStatusCode());
        $content = json_decode($response->getContent(), true);
        $this->assertTrue($content['success']);
        $this->assertEquals('token_falso_123', $content['data']['access_token']);
    }

    /**
     * Teste: Deve retornar erro quando as credenciais forem inválidas.
     */
    public function test_it_should_return_error_when_credentials_are_invalid()
    {
        $requestMock = \Mockery::mock(LoginRequest::class);
        $requestMock->shouldReceive('validated')
            ->once()
            ->andReturn(['email' => 'errado@email.com', 'password' => 'senhaerrada']);

        Auth::shouldReceive('guard')
            ->with('api')
            ->andReturnSelf();

        Auth::shouldReceive('attempt')
            ->with(['email' => 'errado@email.com', 'password' => 'senhaerrada'])
            ->once()
            ->andReturn(false);

        $action = new LoginAction();

        $response = $action($requestMock);

        $this->assertEquals(401, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertFalse($content['success']);
        $this->assertEquals('Credenciais inválidas', $content['message']);
    }
}
