<?php

declare(strict_types=1);

use App\Core\Router;
use App\Core\View;
use App\Model\PageRepository;

$root = dirname(__DIR__);

// Простая автозагрузка классов: App\Core\Router -> src/Core/Router.php
spl_autoload_register(function (string $class) use ($root): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $path = $root . '/src/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

$view = new View($root . '/views');
$pages = new PageRepository($root . '/data/pages.json');
$router = Router::fromCsv($root . '/data/routes.csv', $view, $pages);

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$router->dispatch($method, $path);
