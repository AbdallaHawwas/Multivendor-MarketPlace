# Classifieds Marketplace

A Dubizzle-inspired classifieds platform with multi-vendor support, C2C listings, bilingual Arabic/English UI, and SEO-optimized public pages.

## Stack

| Layer | Technology |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Public frontend | Nuxt 4 (SSR) |
| App frontend | Livewire 3 |
| Admin | Filament v3 |
| Search | Meilisearch |
| Real-time | Laravel Reverb |
| Infrastructure | Docker Compose |

## Architecture

- **Repository + Service + Action + DTO** patterns on the backend
- **Nuxt** serves SEO-critical public pages (`/`, listings, categories, search)
- **Livewire** serves authenticated app flows (`/app/*`)
- **Filament** serves admin panel (`/admin`)

## Quick Start (Docker)

```bash
git clone <repo>
cd classifieds-marketplace
cp .env.example .env

# Start all services
make up

# Install dependencies (first time)
make install

# Generate app key & run migrations
docker compose exec app php artisan key:generate
make fresh

# Open in browser
open http://localhost:8080        # Public site (via nginx → Nuxt)
open http://localhost:8080/app/login   # Livewire app
open http://localhost:8025        # Mailpit (dev email)
open http://localhost:9001        # MinIO console
```

## Services

| Service | Port | Purpose |
|---|---|---|
| nginx | 8080 | Reverse proxy |
| nuxt | 3000 | Public SSR frontend |
| mysql | 3306 | Database |
| redis | 6379 | Cache & queues |
| meilisearch | 7700 | Full-text search |
| reverb | 8081 | WebSockets |
| mailpit | 8025 | Dev email UI |
| minio | 9000/9001 | S3-compatible storage |

## Default Credentials

| Role | Email | Password |
|---|---|---|
| Admin | admin@classifieds.test | password |
| Demo seller | seller@classifieds.test | password |

## Development Commands

```bash
make up          # Start containers
make down        # Stop containers
make fresh       # migrate:fresh --seed
make test        # Run backend + frontend tests
make logs        # Tail all logs
make shell       # Shell into PHP container
make scout       # Re-index listings in Meilisearch
```

## Local Development (without Docker)

Requires PHP 8.3+, Composer, Node 22+, MySQL 8, Redis.

```bash
# Ensure PHP 8.3 is active (macOS Homebrew)
brew link php@8.3 --force --overwrite
export PATH="/opt/homebrew/opt/php@8.3/bin:$PATH"

# Quick start (both servers)
./start.sh

# Or manually:
# Backend
cd backend
cp .env.example .env   # uses SQLite by default
composer install
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve --host=127.0.0.1 --port=8000

# Frontend (separate terminal)
cd frontend
npm install
NUXT_PUBLIC_API_BASE=http://127.0.0.1:8000/api/v1 npm run build
node .output/server/index.mjs

# Frontend dev mode (hot reload — use TMPDIR on macOS)
TMPDIR=/tmp NUXT_PUBLIC_API_BASE=http://127.0.0.1:8000/api/v1 npm run dev
```

## API

Public REST API at `/api/v1/`:

- `GET /listings` — browse/search listings
- `GET /listings/{slug}` — listing detail
- `GET /categories` — category tree
- `GET /categories/{slug}` — category with listings
- `GET /vendors/{slug}` — vendor profile
- `GET /sitemap/listings` — sitemap data

## Project Structure

```
classifieds-marketplace/
├── backend/          Laravel 13 API + Livewire + Filament
├── frontend/         Nuxt 4 public SSR app
├── docker/           Dockerfiles & nginx config
├── docker-compose.yml
├── docker-compose.prod.yml
└── Makefile
```

## Production

```bash
docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d --build
```

Set production env vars for Cloudflare R2, Stripe/Paymob, FCM, and Meilisearch master key.

## License

MIT
