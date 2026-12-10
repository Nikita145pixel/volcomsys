# Структурирование проекта

- Все статические HTML-страницы перенесены в `public/html/`.
- Все PHP-страницы и обработчики перенесены в `public/php/`; админ-панель — в `public/php/admin/`.
- Общий CSS перенесён в `public/css/style.css`; стили форм — в `public/css/auth.css`; регистрация получила отдельный `public/css/register.css`.
- Общий JavaScript расположен в одном файле `public/js/main.js`.
- Исправлены ссылки на CSS/JS и пути PHP bootstrap после переноса файлов.
- Настроены URL-переписывания в `public/.htaccess`, привычные адреса страниц и форм сохранены.
- Добавлена инструкция для OpenServer Panel 6 с сохранением существующего `.osp/project.ini`.
