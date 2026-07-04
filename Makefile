.PHONY: up down build fresh migrate seed test logs shell scout install

up:
	docker compose up -d

down:
	docker compose down

build:
	docker compose build

install:
	docker compose run --rm app composer install
	docker compose run --rm nuxt npm install

fresh:
	docker compose exec app php artisan migrate:fresh --seed
	docker compose exec app php artisan search:setup

migrate:
	docker compose exec app php artisan migrate

seed:
	docker compose exec app php artisan db:seed

test:
	docker compose exec app php artisan test
	cd frontend && npm run test

logs:
	docker compose logs -f

shell:
	docker compose exec app sh

scout:
	docker compose exec app php artisan scout:import "App\\Models\\Listing"

key:
	docker compose exec app php artisan key:generate

horizon:
	docker compose exec app php artisan horizon:status

prod:
	docker compose -f docker-compose.yml -f docker-compose.prod.yml up -d --build
