# News Aggregator

REST API для агрегации новостей из RSS-лент с фронтендом на vanilla JS.

## Стек

- PHP 8.5, MySQL 8.0, Memcached, Nginx
- Docker / Docker Compose
- PHPUnit, PHPStan
- Vanilla JS (фронтенд)

## Установка

### Требования

- Docker и Docker Compose
- Make (опционально)

### Открыть в браузере

- Фронтенд: `http://localhost:3000`
- API: `http://localhost:8081/api/news`
- Категории: `http://localhost:8081/api/categories`

## Основные команды

```bash
make help            # Список всех команд
make up              # Запустить контейнеры
make down            # Остановить
make logs            # Логи
make shell           # Войти в PHP-контейнер
make test            # Тесты
make analyse         # PHPStan
make check           # PHPStan + тесты
make sync            # Синхронизация новостей
make clean           # Очистить кэш и логи
make clean-all       # Полная очистка (включая volumes)

```

### Шаги

```bash
# 1. Клонировать репозиторий
git clone <repo-url>
cd news-aggregator

# 2. Скопировать конфиг
cp backend/.env.example backend/.env

# 3. Запустить контейнеры
make up

# 4. Импортировать схему базы данных
docker compose exec -T mysql mysql -uroot -proot news_aggregator < backend/database/schema.sql

# 5. Установить зависимости
make install

# 6. Синхронизировать новости из RSS
make sync
```

### Конфигурация

Файл `backend/.env` содержит настройки подключения к БД, Memcached и RSS.
Для тестов используется отдельный файл `backend/.env.testing` — его менять не нужно.
