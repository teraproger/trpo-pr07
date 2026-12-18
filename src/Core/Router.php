<?php

declare(strict_types=1);

namespace App\Core;

use App\Controller\ErrorController;
use App\Model\PageRepository;

/**
 * Сопоставляет метод и путь с парой «контроллер — действие».
 * HTML не формирует: это делает контроллер через View.
 */
final class Router
{
    /** @var array<string, array{0: string, 1: string}> ключ: "GET /catalog" */
    private array $routes = [];

    public function __construct(private View $view, private PageRepository $pages)
    {
    }

    public static function fromCsv(string $file, View $view, PageRepository $pages): self
    {
        $router = new self($view, $pages);

        $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return $router;
        }

        // Убираем BOM в начале файла и пропускаем строку заголовка.
        $lines[0] = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
        array_shift($lines);

        foreach ($lines as $line) {
            $parts = str_getcsv($line, ';', '"', '');
            if (count($parts) < 4) {
                continue;
            }
            [$method, $path, $controller, $action] = array_map('trim', $parts);
            $router->add($method, $path, $controller, $action);
        }

        return $router;
    }

    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[strtoupper($method) . ' ' . $path] = [$controller, $action];
    }

    public function dispatch(string $method, string $path): void
    {
        $key = strtoupper($method) . ' ' . $path;

        if (!isset($this->routes[$key])) {
            (new ErrorController($this->view, $this->pages))->notFound();
            return;
        }

        [$controller, $action] = $this->routes[$key];
        $class = 'App\\Controller\\' . $controller;

        if (!class_exists($class) || !method_exists($class, $action)) {
            (new ErrorController($this->view, $this->pages))->notFound();
            return;
        }

        (new $class($this->view, $this->pages))->$action();
    }
}
