# Symphony Study MIS

Учебная медицинская информационная система на Symfony 7.4, PHP 8.4, Doctrine ORM,
PostgreSQL 16, Twig и Symfony Forms. Проект построен как первый вертикальный срез
по пяти переданным DDL-файлам, а не как механическая копия сотен legacy-полей.

> В проекте нет аутентификации, полноценного аудита и других обязательных
> production-механизмов. Используйте только вымышленные данные.

## Быстрый старт

Нужен только Docker Desktop.

```powershell
docker compose up -d --build
docker compose exec app php bin/console doctrine:migrations:migrate --no-interaction
docker compose exec app php bin/console app:demo-data
```

Интерфейс: [http://localhost:8080](http://localhost:8080)

Команда `app:demo-data` идемпотентна: повторный запуск не создаёт дубликаты.

## Что уже работает

- карточки пациентов: поиск, создание, просмотр, редактирование, архивирование и
  безопасное удаление только при отсутствии приёмов;
- приёмы: создание, статусы, анамнез, осмотр и связь с пациентом и моделью;
- одно клиническое заключение на приём;
- модели приёмов и связанные с ними шаблоны;
- серверная валидация и защита изменяющих форм CSRF-токенами;
- Doctrine-миграция с реальными внешними ключами и правилами `RESTRICT/CASCADE`;
- Docker-окружение: Nginx + PHP-FPM + PostgreSQL.

## Основные команды

```powershell
# Состояние контейнеров
docker compose ps

# Список маршрутов
docker compose exec app php bin/console debug:router

# Создать миграцию после изменения Entity
docker compose exec app php bin/console doctrine:migrations:diff

# Применить миграции
docker compose exec app php bin/console doctrine:migrations:migrate

# Проверить mapping и соответствие БД
docker compose exec app php bin/console doctrine:schema:validate

# Проверить DI-контейнер и Twig
docker compose exec app php bin/console lint:container
docker compose exec app php bin/console lint:twig templates

# Первый запуск тестов: создать отдельную БД и применить миграции
docker compose exec app php bin/console doctrine:database:create --env=test
docker compose exec app php bin/console doctrine:migrations:migrate --env=test --no-interaction

# Запустить PHPUnit
docker compose exec app php bin/phpunit

# Логи приложения
docker compose logs -f app nginx
```

## Куда смотреть

- [Учебный гайд](docs/LEARNING_GUIDE.md) — модель, связи, аналогии с Java и
  пошаговое добавление следующей таблицы.
- `src/Entity/` — Doctrine entities и атрибуты mapping.
- `src/Form/` — описание Web-форм.
- `src/Controller/` — HTTP-сценарии.
- `templates/` — Twig UI.
- `migrations/` — версионируемая схема БД.
- `compose.yaml`, `Dockerfile` — окружение.

Исходные DDL-файлы оставлены в корне без изменений как справочный материал.
