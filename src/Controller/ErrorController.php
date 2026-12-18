<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\PageRepository;

final class ErrorController
{
    public function __construct(private View $view, private PageRepository $pages)
    {
    }

    public function notFound(): void
    {
        $this->view->render('404', [
            'title' => 'Страница не найдена',
            'storeName' => $this->pages->get()['store_name'],
        ], 404);
    }
}
