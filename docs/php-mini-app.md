# Минимальное PHP-приложение

Цель — дать рабочий стартовый слой на PHP для тарифов, где нельзя запустить Django/Passenger. Он использует PostgreSQL и переменные из `.env`.

## Структура
- `php_public/index.php` — точка входа, формы регистрации/логина, простые стили.
- `php_app/` — код, который лучше держать вне веб-директории:
  - `env.php` — парсер `.env`.
  - `config.php` — маппинг переменных окружения.
  - `db.php` — подключение к PostgreSQL через PDO.
  - `auth.php` — базовые функции регистрации и входа.
  - `helpers.php` — вспомогательные функции (сессии, redirect, экранирование).

## Настройка
1. Создайте таблицу в PostgreSQL:
   ```sql
   CREATE TABLE IF NOT EXISTS php_users (
     id SERIAL PRIMARY KEY,
     email VARCHAR(255) UNIQUE NOT NULL,
     password_hash TEXT NOT NULL,
     created_at TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP
   );
   ```
2. Заполните `.env` значениями БД (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASSWORD`).
3. Разместите `php_public/` в веб-корне (например, `httpdocs/`), а `php_app/` положите уровнем выше.
4. Откройте `/index.php`, зарегистрируйте пользователя, затем войдите.

## Что переносить дальше
- Шаблоны: можно вынести HTML блоки в отдельные файлы и подключать через `include`.
- Бизнес-логика: добавляйте новые обработчики в `php_public/index.php` или разносите по файлам в `php_app/`.
- Дополнительные сущности: создавайте новые таблицы и добавляйте функции в `php_app/auth.php` по аналогии с существующими запросами.

Если позже появится поддержка Python, можно вернуться к Django-версии, не ломая PHP-обёртку.
