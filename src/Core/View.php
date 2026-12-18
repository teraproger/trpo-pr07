<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Отвечает только за подключение шаблона и передачу в него массива данных.
 */
final class View
{
    public function __construct(private string $viewsPath)
    {
    }

    public function render(string $template, array $data = [], int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: text/html; charset=UTF-8');

        // Сначала готовим содержимое страницы, затем вставляем его в общий layout.
        extract($data);
        ob_start();
        require $this->viewsPath . '/' . $template . '.php';
        $content = ob_get_clean();

        require $this->viewsPath . '/layout.php';
    }
}
