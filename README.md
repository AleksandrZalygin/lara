# Blog Application - Laravel

Приложение "Блог" на Laravel с управлением постами, модерацией комментариев и автоматической публикацией по расписанию.

## Возможности

### Управление контентом
- ✅ Создание, редактирование и удаление постов
- ✅ Публикация и снятие с публикации постов
- ✅ Планирование публикации (scheduled posts)
- ✅ Автоматическая публикация по времени через консольную команду
- ✅ Три статуса постов: draft, scheduled, published

### Комментарии
- ✅ Модерируемое комментирование
- ✅ Все комментарии требуют одобрения администратора
- ✅ Отображение только одобренных комментариев на сайте

### События (Events)
- ✅ `PostPublished` - при публикации поста
- ✅ `PostStatusChanged` - при изменении статуса
- ✅ `CommentCreated` - при создании комментария
- ✅ `CommentApproved` - при одобрении комментария
- ✅ Все события логируются в `storage/logs/laravel.log`

## Быстрый старт

Полная инструкция находится в файле `INSTALLATION.md`

```bash
# 1. Установка зависимостей
php composer.phar install

# 2. Создание базы данных (MySQL)
sudo mysql
# Затем в консоли MySQL:
# CREATE DATABASE IF NOT EXISTS blog_db;
# CREATE USER IF NOT EXISTS 'blog_user'@'localhost' IDENTIFIED BY 'BlogUser@2024!';
# GRANT ALL PRIVILEGES ON blog_db.* TO 'blog_user'@'localhost';
# FLUSH PRIVILEGES; EXIT;

# 3. Настройка .env (уже настроено)
# Проверьте DB_USERNAME и DB_PASSWORD

# 4. Миграции
php artisan migrate

# 5. Запуск сервера (порт 8080, доступен с VDS)
php artisan serve --host=0.0.0.0 --port=8080
```

## Консольные команды

### Публикация запланированных постов
```bash
php artisan posts:publish-scheduled
```

Для автоматического запуска добавьте в crontab:
```bash
* * * * * cd /path/to/project && php artisan posts:publish-scheduled >> /dev/null 2>&1
```

## Структура приложения

### Модели
- `App\Models\Post` - посты блога
- `App\Models\Comment` - комментарии

### События и слушатели
- `App\Events\PostPublished` → `App\Listeners\LogPostPublished`
- `App\Events\PostStatusChanged` → `App\Listeners\LogPostStatusChanged`
- `App\Events\CommentCreated` → `App\Listeners\NotifyAdminAboutComment`
- `App\Events\CommentApproved` → `App\Listeners\LogCommentApproval`

### Контроллеры
- `App\Http\Controllers\PostController` - управление постами
- `App\Http\Controllers\CommentController` - управление комментариями

### Консольные команды
- `App\Console\Commands\PublishScheduledPosts` - автопубликация

## URL-адреса

### Публичные страницы
- `/` - главная (список опубликованных постов)
- `/posts` - все опубликованные посты
- `/posts/{id}` - просмотр поста с комментариями

### Административные страницы
- `/admin/posts` - управление постами
- `/admin/posts/create` - создание поста
- `/admin/posts/{id}/edit` - редактирование поста
- `/admin/comments` - модерация комментариев

## Технологии

- Laravel 12
- PHP 8.3
- MySQL 8.0
- Blade Templates
- Laravel Events & Listeners
