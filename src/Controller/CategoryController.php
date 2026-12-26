<?php

declare(strict_types=1);

namespace Articles\Controller;

use Articles\Repository\ArticleRepository;
use Articles\Repository\CategoryRepository;
use Articles\View;

final class CategoryController
{
    private const PER_PAGE = 6;

    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ArticleRepository $articles,
        private readonly View $view,
    ) {}

    public function show(string $slug): void
    {
        $category = $this->categories->getBySlug($slug);
        if ($category === null) {
            $this->view->notFound('Category not found');
            return;
        }

        $sort = ($_GET['sort'] ?? 'date') === 'views' ? 'views' : 'date';
        $totalArticles = $this->articles->countByCategory($category->id);
        $totalPages = max(1, (int) ceil($totalArticles / self::PER_PAGE));

        $page = max(1, (int) ($_GET['page'] ?? 1));
        if ($page > $totalPages) {
            $page = $totalPages;
        }

        $offset = ($page - 1) * self::PER_PAGE;
        $articles = $this->articles->getByCategory(
            categoryId: $category->id,
            sort: $sort,
            limit: self::PER_PAGE,
            offset: $offset,
        );

        $this->view->render('pages/category.tpl', [
            'title' => $category->name . ' — Blogy.',
            'category' => $category,
            'articles' => $articles,
            'sort' => $sort,
            'page' => $page,
            'totalPages' => $totalPages,
        ]);
    }
}
