<?php
define('DB_HOST', getenv('DB_HOST') ?: 'db');
define('DB_NAME', getenv('DB_NAME') ?: 'portfolio_db');
define('DB_USER', getenv('DB_USER') ?: 'portfolio_user');
define('DB_PASS', getenv('DB_PASS') ?: 'portfolio_pass');
define('DB_CHARSET', 'utf8mb4');
define('SITE_NAME', 'Портфолио разработчика');
define('SITE_DESCRIPTION', 'Персональный сайт-портфолио Full-Stack разработчика');

function getDbConnection(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log('Ошибка подключения к БД: ' . $e->getMessage());
            die('Database connection failed');
        }
    }
    return $pdo;
}

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function getCurrentPage(): string {
    $page = $_GET['page'] ?? 'home';
    $allowedPages = ['home', 'about', 'portfolio', 'skills', 'contact'];
    return in_array($page, $allowedPages) ? $page : 'home';
}