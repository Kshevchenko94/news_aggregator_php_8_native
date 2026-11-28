.PHONY: help up down logs shell test analyse check install composer-update

help: ## Показать все команды
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

up: ## Запустить контейнеры
	docker compose up -d

down: ## Остановить контейнеры
	docker compose down

restart: ## Перезапустить контейнеры
	docker compose restart

logs: ## Логи контейнеров
	docker compose logs -f

shell: ## Войти в PHP контейнер
	docker compose exec php bash

shell-root: ## Войти в PHP контейнер как root
	docker compose exec -u root php bash

install: ## Установить зависимости
	docker compose exec php composer install

composer-update: ## Обновить зависимости
	docker compose exec php composer update

test: ## Запустить тесты
	docker compose exec php composer test

analyse: ## Запустить PHPStan
	docker compose exec php composer analyse

check: ## Запустить все проверки (PHPStan + тесты)
	docker compose exec php composer check

sync: ## Синхронизировать новости
	docker compose exec php php bin/console sync:ria

migrate: ## Запустить миграции
	docker compose exec php php bin/console migrate

seed: ## Запустить сидеры
	docker compose exec php php bin/console seed

clean: ## Очистить кэш и логи
	docker compose exec php rm -rf var/cache/* var/log/*

clean-all: ## Полная очистка (включая volumes)
	docker compose down -v
	rm -rf backend/vendor backend/var/cache backend/var/log

ps: ## Статус контейнеров
	docker compose ps
