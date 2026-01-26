<?php

namespace Tests\Unit\Domain\Product\Actions;

use App\Domain\Product\Actions\CreateProductAction;
use App\Domain\Product\Models\Product;
use App\Domain\Product\Repositories\Commands\CreateProductCommand;
use App\Domain\Product\Requests\CreateProductRequest;
use Mockery;
use Tests\TestCase;

class CreateProductActionTest extends TestCase
{
    public function test_it_creates_a_product_successfully()
    {
        // Arrange
        $data = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100.00,
            'stock' => 10,
        ];

        $request = Mockery::mock(CreateProductRequest::class);
        $request->shouldReceive('validated')->once()->andReturn($data);

        $product = new Product($data);
        $command = Mockery::mock(CreateProductCommand::class);
        $command->shouldReceive('handle')->once()->with($data)->andReturn($product);

        $action = new CreateProductAction($command);

        // Act
        $response = $action($request);

        // Assert
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals('Produto cadastrado com sucesso', $response->getData()->message);
        $this->assertEquals($data['name'], $response->getData()->data->name);
    }

    public function test_it_handles_command_exception()
    {
        // Arrange
        $data = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 100.00,
            'stock' => 10,
        ];

        $request = Mockery::mock(CreateProductRequest::class);
        $request->shouldReceive('validated')->once()->andReturn($data);

        $command = Mockery::mock(CreateProductCommand::class);
        $command->shouldReceive('handle')->once()->andThrow(new \Exception('Database Error', 500));

        $action = new CreateProductAction($command);

        // Act
        $response = $action($request);

        // Assert
        $this->assertEquals(400, $response->getStatusCode());
    }
}
