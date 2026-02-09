# TO-DO TEST TASK Laravel + Vue Project (Docker Deployment)

Цей проєкт — TO-DO дошка на Laravel + Vue, який запускається через Docker
з використанням:

- PHP-FPM
- Nginx
- MySQL
- Node

Docker автоматично:
- встановлює composer-залежності
- збирає Vue
- генерує APP_KEY
- виконує migrations

---

# Requirements

Потрібно встановити:

- Docker
- Docker Compose
- Git

---

# Installation

Клонувати репозиторій:

    git clone <repo-url>
    cd project

Створити `.env`:

    cp .env.example .env

---

# Run project

    docker compose up -d --build

Після запуску автоматично виконуються:

    php artisan key:generate
    php artisan migrate
    npm run build
    composer install

---

# Access application

    http://localhost:8080

---

# Containers

    laravel_app
    laravel_nginx
    laravel_mysql

---

# Useful commands

## Stop containers

    docker compose down

## Restart

    docker compose up -d

## Laravel artisan

    docker exec -it laravel_app php artisan

## Logs

    docker compose logs -f

---

# Deployment (server)

На сервері:

    git pull
    docker compose up -d --build

Готово.

---

