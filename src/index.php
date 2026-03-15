<?php
// Главный файл-маршрутизатор сайта-портфолио
// Все запросы проходят через этот файл (Front Controller Pattern)

declare(strict_types=1);

// Указываем кодировку UTF-8 в HTTP-заголовке
header('Content-Type: text/html; charset=utf-8');

// Подключаем конфигурацию
require_once __DIR__ . '/config.php';

// Определяем текущую страницу
$page = getCurrentPage();

// Список разрешённых страниц и их файлы
$pages = [
    'home'      => __DIR__ . '/pages/home.php',
    'about'     => __DIR__ . '/pages/about.php',
    'portfolio' => __DIR__ . '/pages/portfolio.php',
    'skills'    => __DIR__ . '/pages/skills.php',
    'contact'   => __DIR__ . '/pages/contact.php',
];

// Подключаем шапку
require_once __DIR__ . '/layout/header.php';

// Подключаем содержимое страницы
if (isset($pages[$page]) && file_exists($pages[$page])) {
    require_once $pages[$page];
} else {
    // 404
    http_response_code(404);
    echo '<section class="section"><div class="container" style="text-align:center;padding:80px 20px;">';
    echo '<h1 style="font-size:5rem;color:var(--primary);">404</h1>';
    echo '<p style="color:var(--text-light);margin:1rem 0;">Страница не найдена</p>';
    echo '<a href="/" class="btn btn-primary">На главную</a>';
    echo '</div></section>';
}

// Подключаем подвал
require_once __DIR__ . '/layout/footer.php';
