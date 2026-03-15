<?php
// Подключение конфигурации
if (!defined('DB_HOST')) {
    require_once dirname(__DIR__) . '/config.php';
}
$currentPage = getCurrentPage();

// Получаем информацию о владельце для мета-тегов
$pdo = getDbConnection();
$ownerStmt = $pdo->query('SELECT full_name, title FROM owner LIMIT 1');
$ownerMeta = $ownerStmt->fetch();
$pageTitle = $ownerMeta ? e($ownerMeta['full_name']) . ' — ' . e($ownerMeta['title']) : SITE_NAME;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= SITE_DESCRIPTION ?>">
    <title><?= $pageTitle ?></title>

    <!-- Font Awesome для иконок -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- Основные стили -->
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<!-- =================== НАВИГАЦИЯ =================== -->
<nav class="navbar">
    <div class="nav-inner">
        <a href="/" class="nav-logo"><span>&lt;</span>Портфолио<span>/&gt;</span></a>

        <button class="nav-toggle" id="navToggle" aria-label="Меню">
            <i class="fas fa-bars"></i>
        </button>

        <ul class="nav-links" id="navLinks">
            <li><a href="/?page=home" class="<?= $currentPage === 'home' ? 'active' : '' ?>">
                <i class="fas fa-home"></i> Главная
            </a></li>
            <li><a href="/?page=about" class="<?= $currentPage === 'about' ? 'active' : '' ?>">
                <i class="fas fa-user"></i> Обо мне
            </a></li>
            <li><a href="/?page=portfolio" class="<?= $currentPage === 'portfolio' ? 'active' : '' ?>">
                <i class="fas fa-briefcase"></i> Портфолио
            </a></li>
            <li><a href="/?page=skills" class="<?= $currentPage === 'skills' ? 'active' : '' ?>">
                <i class="fas fa-code"></i> Навыки
            </a></li>
            <li><a href="/?page=contact" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">
                <i class="fas fa-envelope"></i> Контакты
            </a></li>
        </ul>
    </div>
</nav>
