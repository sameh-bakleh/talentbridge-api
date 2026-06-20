# TalentBridge API

A modular Laravel / PHP 8.x backend for a recruitment marketplace — GraphQL API, authentication & RBAC, queued workflows on Redis, automated tests, and Docker/CI.

Consumed by a paired Swift 6 iOS client: https://github.com/sameh-bakleh/talentbridge-ios

> Production-inspired portfolio project — no real users or production traffic.

[![CI](https://github.com/sameh-bakleh/talentbridge-api/actions/workflows/ci.yml/badge.svg)](https://github.com/sameh-bakleh/talentbridge-api/actions/workflows/ci.yml)

## Tech stack

![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![GraphQL](https://img.shields.io/badge/GraphQL-Lighthouse-E10098?logo=graphql&logoColor=white)
![Redis](https://img.shields.io/badge/Redis-queues-DC382D?logo=redis&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![Horizon](https://img.shields.io/badge/Horizon-workers-FF2D20)
![Sentry](https://img.shields.io/badge/Sentry-observability-362D59?logo=sentry&logoColor=white)

PHP 8.4 · Laravel 12 · Lighthouse GraphQL · Sanctum · Horizon · Redis · MySQL · Sentry · PHPUnit · Laravel Pint · GitHub Actions

## Architecture

DDD-inspired modular layers with thin GraphQL resolvers delegating to application services:

```
app/
├── Domain/           # Enums, value objects, domain events
├── Application/      # Use cases (auth, jobs, applications, admin)
├── Infrastructure/   # Eloquent repositories, queues, audit log
└── Interfaces/       # GraphQL resolvers, HTTP controllers
```

| Module | Responsibility |
|--------|----------------|
| **Identity** | Users, roles, Sanctum bearer auth |
| **Jobs** | List, filter, publish / unpublish |
| **Candidates** | Saved jobs, applications |
| **Companies** | Job posts, application review |
| **Notifications** | Queued jobs on apply & status change |
| **Admin** | Approve / reject pending jobs |

**Queued workflows:** domain events → Redis queue → Horizon workers (application submitted, status changed notifications).

## Local setup

### Quick start (SQLite)

```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

GraphQL endpoint: `http://127.0.0.1:8000/graphql`

**Demo users** (password: `password`): `candidate@talentbridge.demo`, `company@talentbridge.demo`, `admin@talentbridge.demo`

### Docker

```bash
docker compose up --build
```

| Service | Port |
|---------|------|
| API | 8000 |
| MySQL | 3307 |
| Redis | 6380 |

### Horizon

```bash
php artisan horizon   # requires Redis, QUEUE_CONNECTION=redis
```

## Running tests

```bash
composer install
cp .env.example .env && php artisan key:generate --force
php artisan test          # PHPUnit feature suite
./vendor/bin/pint --test  # code style
php artisan lighthouse:validate-schema
```

CI runs the same checks on every push.

## API overview

Single GraphQL schema: [`graphql/schema.graphql`](graphql/schema.graphql). Full examples: [`docs/API.md`](docs/API.md).

**Queries:** `me`, `jobs`, `job`, `savedJobs`, `myApplications`, `companyApplications`, `pendingJobs`

**Mutations:** `login`, `logout`, `createJob`, `publishJob`, `saveJob`, `unsaveJob`, `applyToJob`, `updateApplicationStatus`, `approveJob`, `rejectJob`

```graphql
mutation {
  login(email: "candidate@talentbridge.demo", password: "password") {
    token
    user { id name email role }
  }
}
```

Auth: `Authorization: Bearer <sanctum-token>`

## License

MIT — see [LICENSE](LICENSE).

## Author

**Sameh Bakleh** — [GitHub](https://github.com/sameh-bakleh)
