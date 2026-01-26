# Gerenciador de Produtos

Aplicação web para o gerenciamento de produtos, desenvolvida em Laravel e Docker, com foco em boas práticas, arquitetura limpa (DDD/CQRS) e qualidade de código.

## Frontend

O frontend deste projeto está separado em outro repositório. Você pode acessá-lo aqui:
[https://github.com/lucasffgomes/first-d-test-front](https://github.com/lucasffgomes/first-d-test-front)

## Funcionalidades

- **CRUD de Produtos**: Criar, listar, editar e excluir produtos.
- **Autenticação**: Login e proteção de rotas via JWT (API).
- **Validações**: Garantia de integridade dos dados no backend.
- **Arquitetura**: Uso de Actions, Repositories (Commands/Queries), Requests e Resources.

## Requisitos

- [Docker](https://www.docker.com/)
- [Docker Compose](https://docs.docker.com/compose/)

## Como executar a aplicação

1.  **Clone o repositório:**

    ```bash
    git clone https://github.com/seu-usuario/seu-repositorio.git
    cd seu-repositorio
    ```

2.  **Suba os containers com Docker:**

    ```bash
    docker-compose up -d --build
    ```

3.  **Instale as dependências (primeira vez):**

    ```bash
    docker-compose exec app composer install
    ```

4.  **Configure o ambiente:**

    ```bash
    cp .env.example .env
    docker-compose exec app php artisan key:generate
    ```

5.  **Execute as migrações e seeders:**

    ```bash
    docker-compose exec app php artisan migrate --seed
    ```

6.  **Acesse a aplicação:**
    - API: `http://localhost:8000/api`
    - Web: `http://localhost:8000`

## Como executar os testes

docker-compose exec app php artisan test

````

O projeto possui dois tipos de testes:
- **Unitários** (`tests/Unit`): Testam a lógica de domínio de forma isolada (Actions e Classes), utilizando Mocks para simular dependências.
- **Integração (Feature)** (`tests/Feature`): Testam os Endpoints da API, simulando requisições HTTP reais e interação com o banco de dados (login, criação de produtos, etc).

Para rodar apenas um tipo:
```bash
# Apenas Unitários
docker-compose exec app php artisan test --testsuite=Unit

# Apenas Integração
docker-compose exec app php artisan test --testsuite=Feature
````

## Seeders (Mass Data)

O projeto inclui uma Factory e um Seeder para gerar produtos fictícios automaticamente. Isso é útil para popular o banco de dados durante o desenvolvimento.

Para gerar 50 produtos de teste, execute:

```bash
docker-compose exec app php artisan db:seed --class=ProductSeeder
```

Ou, se preferir rodar todos os seeders (incluindo usuários):

```bash
docker-compose exec app php artisan db:seed
```

## Estrutura do Projeto

- **App/Domain**: Contém a lógica de negócio separada por domínios (Product, User, Auth).
- **Actions**: Controladores de fluxo de negócio (Single Action Controllers).
- **Repositories**: Divididos em `Commands` (escrita) e `Queries` (leitura).

## Documentação da API

A coleção de requisições para testar a API (Bruno/Postman) pode ser encontrada na pasta [`docs/bruno-api-collection`](docs/bruno-api-collection).

Para utilizar:

1. Baixe e instale o [Bruno](https://www.usebruno.com/).
2. Abra o Bruno e clique em "Open Collection".
3. Selecione a pasta `docs/bruno-api-collection` deste projeto.
