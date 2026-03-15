# Сайт-портфолио на PHP + MySQL + Docker Compose

Персональный сайт-портфолио, реализованный на PHP 8.2 с базой данных MySQL 8.0, развёртываемый через Docker Compose.

## Структура проекта

```
portfolio-php/
├── docker-compose.yml      # Оркестрация сервисов
├── Dockerfile              # Образ PHP + Apache
├── apache.conf             # Конфигурация Apache
├── README.md               # Документация
├── db/
│   └── init.sql            # Инициализация БД и тестовые данные
└── src/                    # Исходный код PHP-приложения
    ├── index.php            # Точка входа (Front Controller)
    ├── config.php           # Конфигурация и подключение к БД
    ├── .htaccess            # Правила Apache mod_rewrite
    ├── css/
    │   └── style.css        # Стили сайта
    ├── js/
    │   └── main.js          # Клиентский JavaScript
    ├── layout/
    │   ├── header.php       # Шапка и навигация
    │   └── footer.php       # Подвал
    └── pages/
        ├── home.php         # Главная страница
        ├── about.php        # О себе
        ├── portfolio.php    # Портфолио
        ├── skills.php       # Навыки
        └── contact.php      # Контакты (с формой)
```

## Быстрый старт

### Требования
- Docker Desktop (или Docker Engine + Docker Compose)

### Запуск

```bash
# Клонировать / перейти в папку проекта
cd portfolio-php

# Запустить все сервисы
docker compose up -d

# Проверить статус
docker compose ps
```

Сайт будет доступен по адресу: **http://localhost:8080**

### Остановка

```bash
docker compose down
```

### Полный сброс (удаление данных)

```bash
docker compose down -v
```

## Сервисы

| Сервис | Образ | Порт | Описание |
|--------|-------|------|----------|
| `web`  | PHP 8.2 + Apache | 8080 | Веб-сервер с PHP-приложением |
| `db`   | MySQL 8.0 | 3306 | База данных |

## Настройка данных

Все начальные данные находятся в файле `db/init.sql`. После первого запуска данные автоматически загружаются в базу.

Для изменения информации на сайте (имя, bio, проекты, навыки) — отредактируйте `db/init.sql` и пересоздайте контейнеры:

```bash
docker compose down -v
docker compose up -d
```

## Страницы сайта

- `/` или `/?page=home` — Главная с кратким представлением
- `/?page=about` — О себе (биография, опыт, образование)
- `/?page=portfolio` — Портфолио проектов с фильтрацией
- `/?page=skills` — Навыки с прогресс-барами
- `/?page=contact` — Контактная форма (сохраняет в MySQL)
