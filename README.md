# WB API Collector

Сбор данных с тестового API Wildberries (остатки, заказы, продажи, доходы). Laravel 8 + Octane + Docker.

## Запуск

```bash
docker compose up -d --build
docker exec laravel_app php artisan key:generate
docker exec laravel_app php artisan migrate
docker exec laravel_app php artisan api:fetch-data
```
## Доступы к удалённой БД

- Хост: `sorbent6.beget.tech`
- Порт: `3306`
- БД: `sorbent6_wb_coll`
- Пользователь: `sorbent6_wb_coll`
- Пароль: `8utvqQvOzR0`

Таблицы: stocks, orders, sales, incomes, products

## Команды

```bash
# Все данные
php artisan api:fetch-data

# Только остатки
php artisan api:fetch-data --type=stocks

# За период
php artisan api:fetch-data --type=orders --dateFrom=2026-04-01 --dateTo=2026-04-09
```
## Стек
- Laravel 8
- PHP 8.1
- Octane
- MySQL
- Docker