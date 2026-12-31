# Event Ticket API

REST API для мероприятий и билетов на Laravel. Организатор создаёт и публикует мероприятия, покупатель бронирует, оплачивает и возвращает билет.

## Возможности

- регистрация и вход по токену через Laravel Sanctum;
- роли `customer` и `organizer`: создавать мероприятия может только организатор;
- изменять мероприятие и его статус может только автор;
- кэш опубликованных мероприятий в Redis;
- бронирование в транзакции с блокировкой строки, чтобы не продать билетов больше, чем мест;
- единый формат ошибок для всего API.

Оплата учебная: запрос меняет статус билета, платёжный сервис не подключён.

## Стек

PHP 8.4, Laravel 12, PostgreSQL 16, Redis, Nginx, Docker Compose

## Запуск

```bash
git clone https://github.com/ildarxxe/event_ticket_api.git
cd event_ticket_api
cp .env.example .env
docker compose up -d --build
```

Контейнер сам установит зависимости, создаст ключ приложения и выполнит миграции. API доступен по адресу `http://localhost:8000/api/v1`.

## Методы

Все методы, кроме регистрации и входа, требуют заголовок `Authorization: Bearer <token>`.

| Метод | Путь | Описание |
|---|---|---|
| POST | `/auth/sign-up` | регистрация |
| POST | `/auth/sign-in` | вход |
| POST | `/auth/sign-out` | выход |
| GET | `/profile` | профиль |
| GET | `/events` | опубликованные мероприятия |
| GET | `/events/{id}` | одно мероприятие |
| POST | `/events` | создать мероприятие |
| PUT | `/events/{id}` | изменить мероприятие |
| PATCH | `/events/{id}/status` | статус: `draft`, `published` или `cancelled` |
| POST | `/events/{id}/ticket/reserve` | забронировать билет |
| POST | `/events/{id}/ticket/pay` | оплатить билет |
| POST | `/events/{id}/ticket/refund` | вернуть билет |

При регистрации передайте `name`, `password`, `password_confirmation` и `role`: 1 для покупателя, 2 для организатора.

## Структура

- `app/Http`: контроллеры и проверка запросов
- `app/Services`: бизнес-логика
- `app/Repositories`: работа с базой
- `app/Contracts`: интерфейсы сервисов и репозиториев
- `app/Support`: роли, статусы и обработка ошибок
