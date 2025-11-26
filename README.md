## Локальный запуск

1.  Клонируйте репозиторий: `git clone ...`
2.  Установите PHP-зависимости: `composer install`
3.  Установите JS-зависимости: `npm install`
4.  Скопируйте `.env.example` в `.env` и настройте его.
5.  Ключ приложения: `php artisan key:generate`
6.  Настройте переменные окружения для подключения к Supabase (ниже).
7.  Запустите миграции: `php artisan migrate`
8.  Запустите сервер: `php artisan serve`
9.  В другом терминале соберите фронтенд: `npm run dev`

## Переменные окружения для Supabase

DB_CONNECTION=pgsql
DB_HOST=aws-1-eu-west-1.pooler.supabase.com
DB_PORT=5432
DB_DATABASE=postgres
DB_USERNAME=postgres.otaoyhwklofymubewfkl
DB_PASSWORD=010422

## SQL-скрипт: 

INSERT INTO public.products (title, price, stock, image_path, created_at, updated_at) 
VALUES
('Ноутбук Lenovo IdeaPad 3', 55000, 5, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744973_x.jpg', NOW(), NOW()),
('Компьютер MAC', 125000, 3, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744974_x.jpg', NOW(), NOW()),
('iPhone 13', 78000, 8, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744975_y.jpg', NOW(), NOW()),
('iPhone 17', 95000, 2, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744976_y.jpg', NOW(), NOW()),
('iPhone 8', 25000, 15, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744977_x.jpg', NOW(), NOW()),
('Клавиатура Lenovo 3', 3500, 25, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744978_x.jpg', NOW(), NOW()),
('Клавиатура Lenovo 7', 5500, 18, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744979_x.jpg', NOW(), NOW()),
('Мышь игровая Lenovo А7', 2200, 30, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744980_x.jpg', NOW(), NOW()),
('Мышь игровая Lenovo А72', 3200, 12, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744981_x.jpg', NOW(), NOW()),
('Ноутбук Lenovo IdeaPad 7', 89000, 4, 'https://otaoyhwklofymubewfkl.supabase.co/storage/v1/object/public/products/photo_5275994778132744972_x.jpg', NOW(), NOW());