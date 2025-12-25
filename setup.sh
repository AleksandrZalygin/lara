#!/bin/bash

echo "========================================="
echo "Настройка приложения Blog"
echo "========================================="
echo ""

echo "Шаг 1: Настройка MySQL"
echo "Выполните эту команду в отдельном терминале:"
echo ""
echo "  sudo mysql"
echo ""
echo "Затем скопируйте и выполните этот SQL код:"
echo ""
cat << 'SQL'
CREATE DATABASE IF NOT EXISTS blog_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'blog_user'@'localhost' IDENTIFIED BY 'BlogUser@2024!';
GRANT ALL PRIVILEGES ON blog_db.* TO 'blog_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
SQL
echo ""
echo "========================================="
echo ""

read -p "Нажмите Enter после настройки MySQL..."

echo ""
echo "Шаг 2: Выполнение миграций"
php artisan migrate

if [ $? -eq 0 ]; then
    echo ""
    echo "========================================="
    echo "✅ Настройка завершена успешно!"
    echo "========================================="
    echo ""
    echo "Создайте тестовые данные:"
    echo ""
    echo "php artisan tinker"
    echo ""
    echo "Затем выполните в tinker:"
    cat << 'TINKER'
\App\Models\Post::create(['title' => 'Первый пост', 'content' => 'Содержание первого поста', 'status' => 'published', 'published_at' => now()]);
\App\Models\Post::create(['title' => 'Запланированный пост', 'content' => 'Этот пост будет опубликован через 5 минут', 'status' => 'scheduled', 'published_at' => now()->addMinutes(5)]);
exit
TINKER
    echo ""
    echo "Запуск сервера:"
    echo "php artisan serve --host=0.0.0.0 --port=8080"
    echo ""
else
    echo ""
    echo "❌ Ошибка при выполнении миграций"
    echo "Проверьте настройки MySQL и попробуйте снова"
    echo ""
fi
