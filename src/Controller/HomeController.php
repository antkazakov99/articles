<?php

declare(strict_types=1);

namespace Articles\Controller;

use Articles\Repository\ArticleRepository;
use Articles\Repository\CategoryRepository;
use Articles\View;

final class HomeController
{
    private const ARTICLES_PER_CATEGORY = 3;

    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
        private readonly View $view,
    ) {}

    public function index(): void
    {
        $categories = $this->categories->getAllWithArticles();
        $latestByCategory = $this->articles->getLatestPerCategory(self::ARTICLES_PER_CATEGORY);

        $sections = [];
        foreach ($categories as $category) {
            $sections[] = [
                'category' => $category,
                'articles' => $latestByCategory[$category->id] ?? [],
            ];
        }

        $this->view->render('pages/index.tpl', [
            'title' => 'Blogy.',
            'sections' => $sections,
        ]);
    }
}
