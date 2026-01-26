# Documentação da API

URL Base: `http://localhost:8000/api` (ou seu domínio configurado)

## Formato de Resposta

Todas as respostas da API seguem este envelope padrão:

```json
{
  "success": true,
  "message": "Operação realizada com sucesso",
  "data": { ... },
  "errors": null
}
```

---

## Autenticação

### Login

**POST** `/auth/login`

**Payload (Corpo da Requisição):**

```json
{
    "email": "usuario@exemplo.com", // obrigatório, email
    "password": "senha" // obrigatório
}
```

**Resposta (Sucesso):**

```json
{
    "success": true,
    "message": "Login realizado com sucesso",
    "data": {
        "access_token": "eyJ0eX...",
        "token_type": "bearer",
        "expires_in": 3600
    },
    "errors": null
}
```

### Obter Usuário Autenticado (Me)

**GET** `/auth/me`
_Requer Autenticação (Token Bearer)_

**Resposta (Sucesso):**
Retorna o objeto do usuário autenticado atual.

### Logout

**POST** `/auth/logout`
_Requer Autenticação (Token Bearer)_

---

## Usuários

### Registrar Usuário

**POST** `/users/register`

**Payload:**

```json
{
    "name": "Fulano de Tal", // obrigatório, texto, máx: 255 caracteres
    "email": "fulano@tal.com", // obrigatório, email, único
    "password": "senha" // obrigatório, min: 8 caracteres
}
```

**Resposta (Sucesso):**
Retorna o objeto do usuário criado.

---

## Produtos

Todas as rotas de produtos requerem autenticação.

### Listar Produtos

**GET** `/products`
_Requer Autenticação_

**Parâmetros de Consulta (Query Params):**

- `search` (texto, opcional): Buscar por nome ou descrição.
- `page` (inteiro, opcional): Número da página (mínimo: 1).
- `per_page` (inteiro, opcional): Itens por página (mínimo: 1, máximo: 100).
- `min_price` (numérico, opcional): Preço mínimo (>= 0).
- `max_price` (numérico, opcional): Preço máximo (>= 0, deve ser >= min_price).
- `min_stock` (inteiro, opcional): Estoque mínimo (>= 0).
- `max_stock` (inteiro, opcional): Estoque máximo (>= 0, deve ser >= min_stock).

**Resposta (Sucesso):**
Retorna uma lista paginada de produtos.

### Criar Produto

**POST** `/products`
_Requer Autenticação_

**Payload:**

```json
{
    "name": "Nome do Produto", // obrigatório, texto, único
    "description": "Desc", // opcional (nullable), texto
    "price": 99.9, // obrigatório, numérico, > 0
    "stock": 10 // obrigatório, inteiro, >= 0
}
```

**Resposta (Sucesso):**
Retorna o objeto do produto criado.

### Editar Produto

**PATCH** `/products/{id}`
_Requer Autenticação_

**Payload:**
Mesmos campos da Criação de Produto, mas os campos são opcionais (`sometimes`). Envie apenas o que deseja alterar.

- `name`
- `description`
- `price`
- `stock`

**Resposta (Sucesso):**
Retorna o objeto do produto atualizado.

### Deletar Produto

**DELETE** `/products/{id}`
_Requer Autenticação_

**Resposta (Sucesso):**
Mensagem padrão de sucesso.
