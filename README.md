# TalentBridge API

Recruitment marketplace **GraphQL backend** — Laravel, DDD-inspired modules, Horizon queues, and a clean contract for the paired [Swift OS client](https://github.com/sameh-bakleh/talentbridge-ios).

[![CI](https://github.com/sameh-bakleh/talentbridge-api/actions/workflows/ci.yml/badge.svg)](https://github.com/sameh-bakleh/talentbridge-api/actions/workflows/ci.yml)

![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![GraphQL](https://img.shields.io/badge/GraphQL-Lighthouse-E10098?logo=graphql&logoColor=white)
![Redis](https://img.shields.io/badge/Redis-queues-DC382D?logo=redis&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![Horizon](https://img.shields.io/badge/Horizon-queue_dashboard-FF2D20)
![Sentry](https://img.shields.io/badge/Sentry-observability-362D59?logo=sentry&logoColor=white)

## Paired client

This API is designed to be consumed by **[talentbridge-ios](https://github.com/sameh-bakleh/talentbridge-ios)** — a Swift 6 / TCA native client. Together they demonstrate a production-style **Laravel ↔ Swift GraphQL** portfolio pair for EU senior engineering roles.

## Architecture

```
app/
├── Domain/           # Enums, value objects, domain events
├── Application/      # Use cases (auth, jobs, applications, admin)
├── Infrastructure/   # Eloquent, queues, GraphQL helpers, audit log
└── Interfaces/       # GraphQL resolvers, HTTP (Sentry demo)
```

| Module | Responsibility |
|--------|----------------|
| **Identity** | Users, roles, Sanctum auth |
| **Jobs** | List, filter, publish workflow |
| **Candidates** | Saved jobs, applications |
| **Companies** | Job posts, application review |
| **Notifications** | Queued jobs on apply / status change |
| **Admin** | Approve / reject pending jobs |

Resolvers delegate to **application services** — no business logic in GraphQL layer. Domain events trigger **Horizon** workers for async notifications.

## Quick start (local)

```bash
cp .env.example .env
composer install
php artisan key:generate
touch database/database.sqlite   # or configure MySQL in .env
php artisan migrate --seed
php artisan serve
```

**GraphQL:** `http://127.0.0.1:8000/graphql`

**Demo users** (password: `password`):

| Email | Role |
|-------|------|
| `candidate@talentbridge.demo` | Candidate |
| `company@talentbridge.demo` | Company |
| `admin@talentbridge.demo` | Admin |

## Docker

```bash
docker compose up --build
```

| Service | Port |
|---------|------|
| API | 8000 |
| MySQL | 3307 |
| Redis | 6380 |

## Horizon

```bash
# Requires Redis — QUEUE_CONNECTION=redis in .env
php artisan horizon
```

Dashboard: `http://127.0.0.1:8000/horizon`

## Tests

```bash
composer install
cp .env.example .env && php artisan key:generate --force
php artisan test
```

Also runs in CI: Pint, Lighthouse schema validation, PHPUnit.

## GraphQL API overview

Schema: [`graphql/schema.graphql`](graphql/schema.graphql). Full examples: [`docs/API.md`](docs/API.md).

**Queries:** `me`, `jobs`, `job`, `savedJobs`, `myApplications`, `companyApplications`, `pendingJobs`

**Mutations:** `login`, `logout`, `createJob`, `publishJob`, `saveJob`, `unsaveJob`, `applyToJob`, `updateApplicationStatus`, `approveJob`, `rejectJob`

**Sample login:**

```graphql
mutation {
  login(email: "candidate@talentbridge.demo", password: "password") {
    token
    user { id name email role }
  }
}
```

Auth for guarded fields: `Authorization: Bearer <token>`

## Sentry

Set `SENTRY_LARAVEL_DSN` in `.env`. Local demo ( `APP_ENV=local` only):

```bash
curl http://127.0.0.1:8000/dev/sentry-test
```

## License

MIT — see [LICENSE](LICENSE).

## Author

**Sameh Bakleh** — [GitHub](https://github.com/sameh-bakleh)
