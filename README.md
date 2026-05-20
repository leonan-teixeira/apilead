# Prince API

API REST do ecossistema Le Prince — gerenciamento de **leads** capturados pelo site público e **usuários administrativos** do painel, com autenticação via Laravel Sanctum.

## Stack

- **Laravel 10** · PHP 8.1+
- **Sanctum** (autenticação por token)
- **MySQL** (ou SQLite em dev)
- Arquitetura **SOLID** com Actions, FormRequests, Resources e Single-Action separation

## Estrutura

```
app/
├─ Actions/                       Lógica de negócio (SRP — uma classe por operação)
│  ├─ Auth/
│  │  ├─ LoginAction.php
│  │  └─ LogoutAction.php
│  ├─ Lead/
│  │  ├─ CreateLeadAction.php
│  │  ├─ ListLeadsAction.php
│  │  ├─ ShowLeadAction.php
│  │  ├─ UpdateLeadAction.php
│  │  ├─ DeleteLeadAction.php
│  │  └─ ExportLeadsAction.php
│  └─ User/
│     ├─ CreateUserAction.php
│     ├─ ListUsersAction.php
│     ├─ ShowUserAction.php
│     ├─ UpdateUserAction.php
│     └─ DeleteUserAction.php
├─ Http/
│  ├─ Controllers/Api/            Controllers finos: recebem request, delegam pra Action
│  ├─ Requests/                   FormRequests (validação)
│  └─ Resources/                  Transformers de resposta JSON
└─ Models/
   ├─ Lead.php                    IP e User-Agent cifrados (LGPD)
   └─ User.php
```

## Endpoints

### Público (sem autenticação)

| Método | Rota | Descrição |
|---|---|---|
| `POST` | `/api/leads` | Cria lead (formulário público). Throttle 10/min. |
| `POST` | `/api/login` | Autentica e retorna token. Throttle 5/min. |

### Autenticado (`Authorization: Bearer <token>`)

| Método | Rota | Descrição |
|---|---|---|
| `POST` | `/api/logout` | Revoga o token atual |
| `GET`  | `/api/me` | Retorna o usuário autenticado |
| `GET`  | `/api/leads` | Lista leads (paginado, `?search=` e `?per_page=`) |
| `GET`  | `/api/leads/{id}` | Detalhes do lead |
| `PUT`  | `/api/leads/{id}` | Atualiza lead |
| `DELETE` | `/api/leads/{id}` | Remove lead |
| `GET`  | `/api/users` | Lista usuários (paginado) |
| `POST` | `/api/users` | Cria usuário |
| `GET`  | `/api/users/{id}` | Detalhes |
| `PUT`  | `/api/users/{id}` | Atualiza |
| `DELETE` | `/api/users/{id}` | Remove |

## Segurança

- **Senhas** com hash automático (`bcrypt`) via cast `'password' => 'hashed'`.
- **IP e User-Agent** dos leads são cifrados com `APP_KEY` (cast `encrypted`) — atende LGPD.
- **CORS** liberado (`allowed_origins: ['*']`) — proteção real é via token.
- **Throttle** em login (5/min) e formulário público (10/min) para mitigar brute-force e spam.
- **Tokens** revogáveis individualmente ou em massa via `tokens()->delete()`.

## Instalação

```bash
git clone <repo> princeapi
cd princeapi
composer install
cp .env.example .env
php artisan key:generate
```

Configure `.env` com credenciais do banco e rode:

```bash
php artisan migrate
php artisan serve
```

## Criando o primeiro admin

```bash
php artisan tinker --execute="App\Models\User::create(['name' => 'Admin', 'email' => 'admin@exemplo.com', 'password' => 'senha-forte'])"
```

## Exemplo de uso

**Login:**

```http
POST /api/login
Content-Type: application/json

{
  "email": "admin@exemplo.com",
  "password": "senha-forte",
  "device_name": "painel-admin"
}
```

**Resposta:**

```json
{
  "user":  { "id": 1, "name": "Admin", "email": "admin@exemplo.com" },
  "token": "1|abcdefghijklmnopqrstuvwxyz..."
}
```

**Criar lead (público):**

```http
POST /api/leads
Content-Type: application/json

{
  "nome": "João Silva",
  "whatsapp": "(11) 99999-9999",
  "email": "joao@exemplo.com",
  "cidade": "São Paulo",
  "estado": "SP",
  "perfil": "Consumidor",
  "consent": true
}
```

## Padrões adotados

- **SOLID** — cada Action tem uma responsabilidade (`execute()`).
- **Thin Controllers** — controllers só recebem HTTP e delegam.
- **FormRequest** para toda validação (jamais validar no controller).
- **API Resources** para padronizar respostas e nunca vazar campos sensíveis.
- **Sem Repository Pattern** — Eloquent já abstrai dados suficientemente.

## Licença

Projeto privado — todos os direitos reservados a Le Prince · Neymar Jr. Séries.
