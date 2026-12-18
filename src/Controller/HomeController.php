<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\View;
use App\Model\PageRepository;

final class HomeController
{
    public function __construct(private View $view, private PageRepository $pages)
    {
    }

    public function index(): void
    {
        $page = $this->pages->get();

        $this->view->render('home', [
            'title' => 'Главная',
            'storeName' => $page['store_name'],
            'tagline' => $page['tagline'],
            'benefits' => $page['benefits'],
        ]);
    }

    public function about(): void
    {
        $page = $this->pages->get();

        $this->view->render('about', [
            'title' => 'О магазине',
            'storeName' => $page['store_name'],
            'tagline' => $page['tagline'],
        ]);
    }
}
