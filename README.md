# Events App

Aplicação web monolítica para **gerir eventos e participantes** e fazer **inscrições** (relação N:N entre eventos e pessoas). Interface em Blade; sem API REST pública e sem aplicação frontend separada.

---

## Início rápido

### Pré-requisitos

- [Docker](https://docs.docker.com/get-docker/) e Docker Compose v2

### Subir o projeto

```bash
git clone git@github.com:Robsonnsbr/events-app-laravel.git
cd events-app-laravel
cp .env.example .env
docker compose up --build
```

Garanta a chave da app, se ainda não existir: `docker compose exec app php artisan key:generate`

**URL:** [http://localhost:8000](http://localhost:8000)

### O que o sistema faz (resumo)

- Listar, criar e ver **eventos** (data, local, descrição)
- Listar e criar **participantes** (nome, e-mail único)
- **Inscrever** participantes num evento a partir do detalhe do evento, sem duplicar vínculos

---

## Detalhamento técnico

### Stack (implementação)

| Camada | Tecnologias |
|--------|-------------|
| Runtime | PHP 8.4, [Laravel 13](https://laravel.com) |
| Dados | PostgreSQL 16, Eloquent, migrations |
| UI | Blade, Tailwind CSS 4, Alpine.js 3, Vite 8 (opcional) |
| Dev | Docker Compose (`db` + `app`); serviço opcional `vite` (perfil) para HMR |
| Validação | Form Requests, regras no servidor, mensagens de sessão (flash) |

Não há autenticação de utilizador, filas fora do default Laravel nem módulo de relatórios exportáveis.

### Arquitetura

- **Monólito** na raiz do repositório: um único projecto Laravel.
- Fluxo **HTTP clássico**: rotas `web.php` → controladores → vistas Blade → formulários `POST` → `redirect` com `session()->flash()`.
- **Sem** REST JSON; o browser fala só com o Laravel.
- Vistas de erro (403, 404, 419, 500, 503) com layout mínimo (Tailwind via CDN) para continuar acessíveis se o Vite não estiver disponível.

O layout da app carrega **Vite** quando existe `public/hot` (dev) ou ficheiro de manifesto em `public/build/`; caso contrário usa **Tailwind + Alpine em CDN** (Play CDN) para o mesmo aspecto sem build obrigatório.

### Estrutura de pastas (relevante)

```text
app/
  Http/Controllers/          # EventController, ParticipantController, EventParticipantController
  Http/Requests/             # StoreEventRequest, StoreParticipantRequest, AttachParticipantRequest
  Models/                    # Event, Participant (belongsToMany)
  Providers/                 # ex.: Paginator::useTailwind(), deteção de assets Vite
database/
  factories/                 # EventFactory, ParticipantFactory
  migrations/                # events, participants, event_participant (pivot)
  seeders/                   # DatabaseSeeder, DemoDataSeeder
resources/
  views/                     # layouts, events/*, participants/*, errors/*, partials/*
  css/                       # app.css (Tailwind v4)
  js/                        # app.js (Alpine)
routes/
  web.php                    # Única superfície de rotas da aplicação
docker-compose.yml
Dockerfile
docker-entrypoint.sh
```

### Banco de dados

- `events`: nome, descrição, `date` (`timestampTz`), local, timestamps.
- `participants`: nome, e-mail **único**, timestamps.
- `event_participant`: `event_id`, `participant_id`, `unique(event_id, participant_id)`, `onDelete cascade`, `timestampsTz`.

A lógica de inscrição usa `syncWithoutDetaching` e verificação explícita para evitar duplicar vínculo com mensagem amigável.

### Rotas web principais

| Método | Caminho | Nome (named route) | Descrição |
|--------|---------|--------------------|-----------|
| `GET` | `/` | — | Redireciona para listagem de eventos |
| `GET` / `POST` | `/events`, `/events/create` | `events.*` | Listar, formulário e criar evento |
| `GET` | `/events/{event}` | `events.show` | Detalhe e inscritos + form de inscrição |
| `POST` | `/events/{event}/participants` | `events.participants.store` | Vincular participante |
| `GET` / `POST` | `/participants`, `/participants/create` | `participants.*` | Listar e criar participante |

### Configuração (`.env`)

Ficheiro único na raiz (a partir de `.env.example`), sem `.env` de “backend” separado.

- **`APP_URL`:** por defeito alinhado a `http://localhost:8000` em dev.
- **`DB_*`:** o serviço Compose `db` lê o mesmo ficheiro; `DB_HOST=db` dentro da rede Docker.
- **`VITE_DEV_SERVER_URL`:** ex. `http://localhost:5173` quando o Vite corre no host com porto exposto.
- Sessão em ficheiro (`SESSION_DRIVER=file`) para o servidor embutido de desenvolvimento.

### Docker

- Serviço **`db`:** imagem `postgres:16-alpine`, volume `pgdata`, saúde com `pg_isready`.
- Serviço **`app`:** build do `Dockerfile` (PHP + extensão `pgsql` + Composer, utilizador non-root, entrypoint com `composer install` se necessário, `php artisan migrate --force`, `php artisan serve` na porta 8000).
- **Perfil `vite`:** `docker compose --profile vite up` — sobe `node:20-alpine` com `npm run dev` (requer `docker pull` da imagem Node); opcional para hot reload de CSS/JS.

Comandos úteis: `docker compose logs -f app`, `docker compose exec app php artisan tinker`, `docker compose down` (e `down -v` para apagar o volume da base local).

### Dados de demonstração

- Seeder: **20 eventos**, **40 participantes**, com vínculos aleatórios por evento; **reaply** limpa tabelas de demo antes (ver `DemoDataSeeder`).

```bash
docker compose exec app php artisan db:seed
# ou
docker compose exec app php artisan db:seed --class=DemoDataSeeder
```
<p align="center">
  <img width="749" height="410" src="https://github.com/user-attachments/assets/70de942f-a054-405b-8153-15099d450d8c" style="margin-bottom:20px;" />
</p>

<p align="center">
  <img width="681" height="359" src="https://github.com/user-attachments/assets/80ce2262-4683-4343-a573-12e53fc5ee98" style="margin-bottom:20px;" />
</p>

<p align="center">
  <img width="519" height="410" src="https://github.com/user-attachments/assets/b9dc27da-8b28-4091-8222-c98c0901880e" style="margin-bottom:20px;" />
</p>

<p align="center">
  <img width="332" height="400" src="https://github.com/user-attachments/assets/7c41e2f1-baff-4ffc-a3c3-252d73833576" />
</p>
