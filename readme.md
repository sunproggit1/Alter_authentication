# Alter Authentication

**Alter Authentication** — система двухфакторной аутентификации на Django. Для тарифов без Docker и Python добавлен минимальный PHP-слой, который работает на PostgreSQL и читает переменные из `.env`.

## Варианты запуска

### 1) Django (Python 3.8+)
Для полнофункциональной версии используйте локальную машину или тариф с поддержкой Python/Passenger.

1. Создайте `.env` в корне:
   ```
   SECRET_KEY='ваш_секретный_ключ'
   DEBUG=TRUE
   DJANGO_ALLOWED_HOSTS=localhost,127.0.0.1
   DB_NAME='admin'
   DB_USER='admin'
   DB_PASS='admin'
   DB_HOST='localhost'
   DB_PORT='5432'

   EMAIL_BACKEND='django.core.mail.backends.smtp.EmailBackend'
   EMAIL_HOST='smtp.gmail.com'
   EMAIL_PORT=587
   EMAIL_USE_TLS=True
   EMAIL_HOST_USER=''  # почта для рассылки
   EMAIL_HOST_PASSWORD=''  # пароль приложения
   DEFAULT_FROM_EMAIL=''  # отправитель по умолчанию
   ```
2. Установите зависимости и запустите сервер:
   ```bash
   python -m venv .venv
   . .venv/bin/activate
   pip install -r requirements.txt
   python manage.py migrate
   python manage.py collectstatic --noinput
   python manage.py runserver 0.0.0.0:8000
   ```
3. Подробный чек-лист для Plesk/Passenger: [docs/plesk-deployment.md](docs/plesk-deployment.md).

### 2) Мини-приложение на PHP (для тарифов без Python)
Этот вариант даёт базовый логин/регистрацию на PHP + PostgreSQL и может быть развернут на тарифах, где доступны только PHP/CMS.
Подробный чек-лист именно для ps.kz и Git-формы «Развернуть» — см. [docs/pskz-git-deploy.md](docs/pskz-git-deploy.md).

1. Подготовьте `.env` (используются те же DB_* переменные, что и у Django):
   ```
   DB_NAME='admin'
   DB_USER='admin'
   DB_PASS='admin'  # поддерживается и DB_PASSWORD
   DB_HOST='localhost'
   DB_PORT='5432'
   APP_URL='https://example.com'  # опционально
   ```
2. Создайте таблицу для PHP-слоя (PostgreSQL):
   ```sql
   CREATE TABLE IF NOT EXISTS php_users (
     id SERIAL PRIMARY KEY,
     email VARCHAR(255) UNIQUE NOT NULL,
     password_hash TEXT NOT NULL,
     created_at TIMESTAMPTZ DEFAULT CURRENT_TIMESTAMP
   );
   ```
3. Скопируйте содержимое `php_public/` в корень веб-директории (на Plesk это обычно `httpdocs/`). Файлы из `php_app/` держите вне веб-директории и подключайте через `require_once` как в примере `php_public/index.php`.
4. Проверьте работу локально, если установлен PHP:
   ```bash
   php -S 0.0.0.0:8000 -t php_public
   ```
5. После деплоя откройте `/index.php`, зарегистрируйтесь и войдите. Файлы можно расширять, перенося бизнес-логику и шаблоны из Django.

Дополнительные подсказки по работе на PHP-хостинге: [docs/php-hosting-migration.md](docs/php-hosting-migration.md).

## Скриншоты (Django UI)

Интерфейс логина

![alt text](image.png)

Графический тест

![alt text](image-1.png)
