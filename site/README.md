# MVC project

## Запуск через Docker

```bash
docker compose up --build
```

Сайт будет доступен по адресу:

```text
http://localhost:8080
```

## Запуск без Docker

Нужны PHP 8.1+, PostgreSQL и расширение `pdo_pgsql`.

```bash
psql -U postgres -d project_output -f database/schema.sql
php -S 127.0.0.1:8080 index.php
```

Переменные окружения:

```text
DB_HOST=127.0.0.1
DB_PORT=5432
DB_NAME=project_output
DB_USER=postgres
DB_PASSWORD=postgres
```
