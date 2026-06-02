.PHONY: build init up down sh composer console test psalm cs-fix migrate

build:
	docker compose build

init:
	docker compose up -d --build
	docker compose exec products-import composer install
	docker compose exec products-import php bin/console doctrine:migrations:migrate --no-interaction

up:
	docker compose up -d --build

down:
	docker compose down

sh:
	docker compose exec products-import sh

composer:
	docker compose exec products-import composer $(filter-out $@,$(MAKECMDGOALS))

console:
	docker compose exec products-import php bin/console $(filter-out $@,$(MAKECMDGOALS))

migrate:
	docker compose exec products-import php bin/console doctrine:migrations:migrate --no-interaction

test:
	docker compose exec products-import vendor/bin/phpunit

psalm:
	docker compose exec products-import vendor/bin/psalm

cs-fix:
	docker compose exec products-import vendor/bin/php-cs-fixer fix

%:
	@:
