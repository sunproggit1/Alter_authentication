# Развертывание Alter Authentication на Plesk без Docker

Этот чек-лист поможет запустить Django‑приложение на тарифе Plesk, где Docker недоступен и SSH ограничен. Перед началом убедитесь, что база данных PostgreSQL создана в панели.

## 1. Проверка доступности Python/Passenger
1. Войдите в панель Plesk и откройте раздел **«Сайты и домены»**.
2. Проверьте наличие пункта **«Python»** в левом меню или в карточке домена (иногда он называется **"Python App"** или **"Настройка Python"**).
3. Если пункта нет, зайдите в **«Расширения» → «Каталог»** и найдите расширение **Python**. Установите его, если это допускает тариф.
4. Если расширение недоступно или установка запрещена тарифом, уточните у хостинга поддержку Passenger/WSGI или FastCGI. Без одной из этих опций Django‑приложение штатно не запустить — останется только переход на тариф с Python или внешний хостинг.

## 2. Настройка приложения при наличии расширения Python
1. В разделе **Python** выберите корневую папку приложения (например, `httpdocs/main_app`).
2. Укажите файл входа: для Django обычно `passenger_wsgi.py` или `wsgi.py`. Поместите его рядом с `manage.py`.
3. Включите виртуальное окружение: в панели должна быть кнопка **"Установить зависимости"** или поле для пути к окружению. Загрузите `requirements.txt` через File Manager или Git‑деплой и нажмите установку.
4. Добавьте переменные окружения: 
   - `DJANGO_SETTINGS_MODULE=alter_authentication.settings`
   - `SECRET_KEY=<ваш ключ>`
   - `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_HOST`, `DB_PORT`
5. Выполните `python manage.py migrate` и `python manage.py collectstatic` через кнопку **"Запустить команду"** (или через доступный SSH, если можно). Если в панели нет такой кнопки, попросите поддержку выполнить эти команды или подключите Git post-deploy hook (см. пункт 4).

### Пример `passenger_wsgi.py`
Разместите файл рядом с `manage.py`:

```python
import os
import sys
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parent
os.chdir(BASE_DIR)
sys.path.insert(0, str(BASE_DIR))

os.environ.setdefault("DJANGO_SETTINGS_MODULE", "alter_authentication.settings")

from django.core.wsgi import get_wsgi_application  # noqa: E402
application = get_wsgi_application()
```

## 3. Статические файлы и медиа
- После `collectstatic` укажите в настройках Python/Passenger путь к статике, если панель его требует, или разместите статику в `httpdocs/static/`.
- Для медиа-файлов настройте директорию `httpdocs/media/` и убедитесь, что у веб-сервера есть права записи.

## 4. Git‑деплой (если доступен в панели)
1. Включите пункт **«Развернуть с помощью Git»** в карточке сайта.
2. Подключите репозиторий (HTTPS или SSH) и выберите каталог выкладки `httpdocs/main_app`.
3. В post-deploy hook добавьте команды:
   ```bash
   python -m venv venv
   . venv/bin/activate
   pip install -r requirements.txt
   python manage.py migrate
   python manage.py collectstatic --noinput
   touch tmp/restart.txt
   ```
   Файл `tmp/restart.txt` сигнализирует Passenger перезапустить приложение.

## 5. Если Python недоступен
- Уточните у поддержки, можно ли временно включить FastCGI/Passenger.
- Если в разделе «Приложения» доступны только PHP‑CMS (Drupal, Joomla, Moodle, phpBB, PrestaShop, WordPress), как на стандартном тарифе, значит сервер рассчитан на PHP‑хостинг без Python/Passenger. В таком случае Django не запустится нативно.
- Дальнейшие варианты:
  - Перейти на тариф с поддержкой Python/Passenger или попросить поддержку включить соответствующее расширение.
  - Временно развернуть backend на внешнем сервисе (VPS/PAAS) и в Plesk использовать только статический фронтенд/лендинг либо поставить обратный прокси на внешний API (если панель позволяет менять прокси‑правила).
  - Если нужен быстрый старт «из коробки», выбрать одну из доступных CMS и подключить её к существующей базе только для витрины, а Python‑backend перенести в другое место.

## 6. Что написать поддержке
```
Добрый день! Подскажите, доступно ли на моём тарифе расширение Python (Passenger/WSGI) или возможность включить FastCGI для запуска Django-приложения? Нужен доступ к установке зависимостей из requirements.txt и выполнению manage.py команд.
```

Если подтверждают, что Python недоступен, без смены тарифа запустить Django полноценно не получится.
