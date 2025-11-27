# Laravel Data Import

Проект для импорта данных (Sales, Orders, Stocks, Incomes) из внешнего API в базу данных MySQL.

## Параметры доступа к БД

Параметры подключения к базе данных:

https://freedb.tech/dashboard/

https://phpmyadmin.freedb.tech/

- **Host:** `sql.freedb.tech`
- **Port:** `3306`
- **Database:** `freedb_laraveltestdb`
- **Username:** `freedb_laraveldbuser`
- **Password:** `6Sw%hRNapj7@sNk`

## Структура проекта

- `app/Console/Commands/ImportData.php` — Консольная команда, запускающая процесс.
- `app/Services/Import/` — Сервисы импорта:
    - `AbstractImporter.php` — Базовый класс с логикой.
    - `SalesImporter.php`, `OrdersImporter.php`, и т.д. — Импортеры.
