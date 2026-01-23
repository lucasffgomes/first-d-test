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
     *
     * Explicação Didática:
     * 1. 'Mocking' (Simulação): Fingimos que o Request e a Autenticação existem e funcionam de certa forma.
     *    Isso isola o teste, focando apenas na lógica da nossa Action, sem depender do banco de dados real.
     * 2. 'Assertions' (Afirmações): Verificamos se o resultado foi exatamente o que esperávamos.
     */
    public function test_it_should_return_token_when_credentials_are_valid()
    {
        // 1. Preparação (Arrange)
        
        // Criamos um "Dublê" (Mock) do Request para simular os dados enviados pelo usuário
        $requestMock = \Mockery::mock(LoginRequest::class);
        $requestMock->shouldReceive('validated')
            ->once() // Esperamos que seja chamado uma vez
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

        // Instanciamos a nossa Action (o código que queremos testar)
        $action = new LoginAction();

        // 2. Execução (Act)
        // Chamamos a Action passando o nosso Request simulado
        $response = $action($requestMock);

        // 3. Verificação (Assert)
        
        // Verificamos se o status da resposta é 200 (OK)
        $this->assertEquals(200, $response->getStatusCode());
        
        // Verificamos se o JSON da resposta contém os dados esperados
        $content = json_decode($response->getContent(), true);
        $this->assertTrue($content['success']); // Deve ser true
        $this->assertEquals('token_falso_123', $content['data']['access_token']); // O token deve ser o que simulamos
    }

    /**
     * Teste: Deve retornar erro quando as credenciais forem inválidas.
     */
    public function test_it_should_return_error_when_credentials_are_invalid()
    {
        // 1. Preparação
        
        // Mock do Request novamente, mas agora focando no caso de falha
        $requestMock = \Mockery::mock(LoginRequest::class);
        $requestMock->shouldReceive('validated')
            ->once()
            ->andReturn(['email' => 'errado@email.com', 'password' => 'senhaerrada']);

        // Mock do Guard
        Auth::shouldReceive('guard')
            ->with('api')
            ->andReturnSelf();

        // Aqui está a diferença: Simulamos que o 'attempt' vai falhar (retornar false)
        Auth::shouldReceive('attempt')
            ->with(['email' => 'errado@email.com', 'password' => 'senhaerrada'])
            ->once()
            ->andReturn(false); // Retorna falso indicando falha no login

        $action = new LoginAction();

        // 2. Execução
        $response = $action($requestMock);

        // 3. Verificação
        
        // Esperamos um erro 401 (Não autorizado)
        $this->assertEquals(401, $response->getStatusCode());
        
        $content = json_decode($response->getContent(), true);
        $this->assertFalse($content['success']); // Success deve ser false
        $this->assertEquals('Credenciais inválidas', $content['message']); // A mensagem deve ser de erro
    }
}
