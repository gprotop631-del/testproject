# Тестовое задание PHP-разработчик

## Состав проекта

1. **Laravel-приложение** с:
   - Консольной командой `jokes:fetch`, которая каждые 5 минут получает шутку с `https://official-joke-api.appspot.com/random_joke` и сохраняет в БД.
   - API-маршрутом `/api/jokes`, отдающим массив записей в формате JSON.
   - JS-скриптом `testlist-filter.js` для фильтрации полей на странице по выбранному типу.
2. **Дополнительное задание** — счетчик посещений:
   - JS-скрипт `tracker.js` для сбора данных (IP, город, устройство) и отправки на сервер.
   - Backend с SQLite для хранения данных.
   - Страница статистики `/stats` с авторизацией, графиком посещений по часам и круговой диаграммой по городам.

---

## Установка и запуск

### Требования
- PHP >= 8.2
- Composer
- SQLite (или MySQL)
- Node.js (для фронтенд-скриптов, опционально)

### Шаги

1. **Установка зависимостей**
   ```bash
   composer install
   ```

2. **Настройка окружения**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Создание базы данных (SQLite)**
   ```bash
   touch database/database.sqlite
   ```

4. **Миграции**
   ```bash
   php artisan migrate
   ```

5. **Запуск планировщика (для сбора шуток каждые 5 минут)**
   Добавьте в crontab:
   ```bash
   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
   ```
   Либо запускайте вручную:
   ```bash
   php artisan jokes:fetch
   ```

6. **Запуск dev-сервера**
   ```bash
   php artisan serve
   ```

Приложение будет доступно по `http://localhost:8000`.

---

## API и маршруты

| Метод | Маршрут | Описание |
|-------|---------|----------|
| GET | `/api/jokes` | JSON-массив всех шуток из БД |
| POST | `/api/visit` | Записать посещение |
| GET | `/api/visit/stats` | JSON-статистика посещений |
| GET | `/stats` | Страница статистики (требует авторизацию) |
| GET | `/stats/login` | Форма входа в статистику |

### Доступ к статистике
- Логин: `admin` (или значение из `STATS_LOGIN` в `.env`)
- Пароль: `secret` (или значение из `STATS_PASSWORD` в `.env`)

---

## JS-скрипты

### Фильтрация полей (testlist-filter.js)
Подключите к странице `http://test.amopoint-dev.ru/testzz/testlist.html`:
```html
<script src="https://your-domain.com/js/testlist-filter.js"></script>
```

**Алгоритм:** при изменении `<select name="type_val">` скрипт проходит по всем элементам с атрибутом `name` и показывает только те, чей `name` содержит выбранное значение.

**Альтернативы:**
- jQuery filter/show/hide — возможно, но зависимость от устаревшей jQuery 1.8.3 хрупкая.
- CSS-классы — требует изменения разметки страницы, что невозможно без доступа к серверу.
- data-атрибуты — более семантично, но на целевой странице уже заданы `name`.
- MutationObserver — избыточен для статической страницы.

**Выбрано нативное решение** за надежность, скорость и отсутствие внешних зависимостей.

### Трекер посещений (tracker.js)
Подключите к любому сайту:
```html
<script src="https://your-domain.com/js/tracker.js" data-endpoint="https://your-domain.com/api/visit"></script>
```

Собирает:
- IP и город (через ipapi.co)
- Устройство (User-Agent parsing)
- User-Agent

Использует `navigator.sendBeacon` для надежной отправки при закрытии страницы.

---

## Деплой

1. Загрузите файлы на хостинг с поддержкой PHP >= 8.2.
2. Укажите `DocumentRoot` в папку `public/`.
3. Убедитесь, что включен модуль `mod_rewrite` (Apache) или настроены правила (Nginx).
4. Создайте `.env` и запустите `php artisan migrate`.
5. Настройте cron для `php artisan schedule:run` каждую минуту.

### Пример Nginx
```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /var/www/your-domain.com/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

---

## Структура проекта

```
larawel/
├── app/
│   ├── Console/Commands/FetchJokes.php
│   ├── Http/Controllers/
│   │   ├── JokeController.php
│   │   ├── VisitorController.php
│   │   └── StatsController.php
│   ├── Http/Middleware/StatsAuth.php
│   └── Models/
│       ├── Joke.php
│       ├── Visitor.php
│       └── User.php
├── bootstrap/
├── config/
├── database/migrations/
├── public/js/
│   ├── testlist-filter.js
│   └── tracker.js
├── resources/views/
│   ├── welcome.blade.php
│   ├── login.blade.php
│   └── stats.blade.php
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── .env.example
├── composer.json
└── README.md
```
