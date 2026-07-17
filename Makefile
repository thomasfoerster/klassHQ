.PHONY: all up down build fresh logs test clear-cache

# Alles hochfahren und Datenbank frisch seeden
all: build up fresh
	@echo ""
	@echo "klassHQ läuft:"
	@echo "  App:     http://localhost:8100"
	@echo "  Vite:    http://localhost:5273"
	@echo "  Mailpit: http://localhost:8125"

build:
	docker compose build

up:
	docker compose up -d

down:
	docker compose down

# Warten bis composer install im app-Container durch ist, dann fresh-seed
fresh:
	@echo "Warte auf app-Container..."
	@until docker compose exec app test -f vendor/autoload.php 2>/dev/null; do sleep 2; done
	docker compose exec app php artisan migrate:fresh --seed

logs:
	docker compose logs -f

test:
	docker compose exec app php artisan test

clear-cache:
	docker compose exec app php artisan optimize:clear
