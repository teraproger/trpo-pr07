<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\PageRepository;

final class CatalogController
{
    public function __construct(private View $view, private PageRepository $pages)
    {
    }

    public function index(): void
    {
        // Тестовые товары. Полноценная модель будет в следующей работе.
        $items = [
            ['id' => 1, 'title' => 'Тетрадь в клетку', 'price' => 45],
            ['id' => 2, 'title' => 'Набор ручек', 'price' => 120],
            ['id' => 3, 'title' => 'Учебник по PHP', 'price' => 890],
        ];

        $this->view->render('catalog', [
            'title' => 'Каталог',
            'storeName' => $this->pages->get()['store_name'],
            'items' => $items,
        ]);
    }
}
