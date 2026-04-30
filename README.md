# Каталог товаров

Веб-приложение «Каталог товаров» с публичной витриной и админ-панелью.

**Стек:** Laravel 13, Vue.js 3 (Composition API), Inertia.js, Tailwind CSS 4, PostgreSQL 16, Docker Compose.

---

## Требования

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) (включает Docker Compose)
- Свободные порты: **80**, **5173**, **5432**

---

## Установка и запуск

### 1. Клонировать репозиторий

```bash
git clone <url-репозитория>
cd catalog
```

### 2. Создать файл окружения

```bash
cp .env.example .env
```

Открыть `.env` и заменить настройки базы данных на:

```
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=catalog
DB_USERNAME=catalog
DB_PASSWORD=secret
```

### 3. Собрать и запустить контейнеры

```bash
docker compose up -d --build
```

Дождитесь, пока все 4 контейнера будут в статусе **Up**:

```bash
docker compose ps
```

Должны быть запущены: `catalog_app`, `catalog_nginx`, `catalog_postgres`, `catalog_node`.

### 4. Установить PHP-зависимости

```bash
docker compose exec app composer install
```

### 5. Сгенерировать ключ приложения

```bash
docker compose exec app php artisan key:generate
```

### 6. Выполнить миграции и заполнить БД тестовыми данными

```bash
docker compose exec app php artisan migrate --seed
```

### 7. Открыть в браузере

```
http://localhost
```

> Первый запуск контейнера `node` занимает ~15–20 секунд (установка npm-пакетов и сборка Vite).
> Если страница пустая — подождите и обновите (Ctrl+F5).
>
> **Важно:** приложение работает на `http://localhost` (порт 80), а не на `localhost:5173`.

---

## Использование

### Публичная часть

| URL | Описание |
|-----|----------|
| `http://localhost` | Главная — список товаров с фильтром по категориям и пагинацией |
| `http://localhost/product/{id}` | Детальная карточка товара |

- Кнопки категорий вверху страницы фильтруют товары
- Пагинация по 15 товаров на страницу
- Клик по карточке открывает детальную страницу товара

### Вход в админ-панель

Перейдите на **http://localhost/login** и введите:

```
Email:    admin@example.com
Пароль:   password
```

### Админ-панель

| URL | Описание |
|-----|----------|
| `http://localhost/admin/products` | Таблица всех товаров |
| `http://localhost/admin/products/create` | Форма создания товара |
| `http://localhost/admin/products/{id}/edit` | Форма редактирования товара |

Доступные действия:
- **Добавить товар** — кнопка вверху таблицы
- **Редактировать** — ссылка в строке товара
- **Удалить** — кнопка в строке товара (с подтверждением)
- **Выйти** — кнопка в навигации

---

## REST API

Все эндпоинты доступны по префиксу `/api`.

### Публичные (без авторизации)

| Метод | URL | Описание |
|-------|-----|----------|
| GET | `/api/products` | Список товаров (пагинация, 15 шт.) |
| GET | `/api/products?category_id=1` | Фильтр по категории |
| GET | `/api/products/{id}` | Один товар с категорией |
| GET | `/api/categories` | Все категории |
| POST | `/api/login` | Аутентификация (возвращает токен) |

### Защищённые (Bearer-токен)

| Метод | URL | Описание |
|-------|-----|----------|
| POST | `/api/products` | Создать товар |
| PUT | `/api/products/{id}` | Обновить товар |
| DELETE | `/api/products/{id}` | Удалить товар |
| POST | `/api/logout` | Выйти |

### Пример работы с API

```bash
# 1. Получить токен
curl -X POST http://localhost/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@example.com","password":"password"}'

# Ответ: {"user":{...},"token":"1|abc123..."}

# 2. Создать товар (подставить полученный токен)
curl -X POST http://localhost/api/products \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer 1|abc123..." \
  -d '{"name":"Новый товар","price":999.99,"category_id":1,"description":"Описание товара"}'

# 3. Получить список товаров
curl http://localhost/api/products

# 4. Фильтр по категории
curl http://localhost/api/products?category_id=3
```

---

## Структура проекта

```
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                # API: AuthController, ProductController, CategoryController
│   │   │   └── PageController.php  # Inertia-контроллер (веб-страницы + формы)
│   │   ├── Middleware/
│   │   │   └── HandleInertiaRequests.php
│   │   ├── Requests/               # StoreProductRequest, UpdateProductRequest
│   │   └── Resources/              # ProductResource, CategoryResource
│   └── Models/                     # Category, Product (+ SoftDeletes)
├── database/
│   ├── factories/                  # CategoryFactory, ProductFactory
│   ├── migrations/                 # categories, products
│   └── seeders/                    # UserSeeder, CategorySeeder, ProductSeeder
├── resources/js/
│   ├── Layouts/
│   │   ├── AppLayout.vue           # Публичный layout
│   │   └── AdminLayout.vue         # Layout админ-панели
│   └── Pages/
│       ├── Home.vue                # Главная (каталог)
│       ├── ProductShow.vue         # Карточка товара
│       ├── Auth/Login.vue          # Страница входа
│       └── Admin/
│           ├── ProductIndex.vue    # Таблица товаров
│           ├── ProductCreate.vue   # Форма создания
│           └── ProductEdit.vue     # Форма редактирования
├── routes/
│   ├── api.php                     # API-маршруты (Sanctum)
│   └── web.php                     # Веб-маршруты (Inertia)
├── docker/
│   ├── nginx/nginx.conf
│   └── php/Dockerfile
└── docker-compose.yml              # app, nginx, postgres, node
```

---

## Остановка

```bash
docker compose down
```

Полная очистка (включая данные БД):

```bash
docker compose down -v
```
