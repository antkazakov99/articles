<?php

declare(strict_types=1);

namespace Articles\Controller;

use Articles\Repository\ArticleRepository;
use Articles\Repository\CategoryRepository;
use Articles\View;

final class ArticleController
{
    private const SIMILAR_LIMIT = 3;

    public function __construct(
        private readonly ArticleRepository $articles,
        private readonly CategoryRepository $categories,
        private readonly View $view,
    ) {}

    public function show(string $slug): void
    {
        $article = $this->articles->getBySlug($slug);
        if ($article === null) {
            $this->view->notFound('Article not found');
            return;
        }

        $this->articles->incrementViews($article->id);
        $article->incrementViews();
        $article->setCategories($this->categories->getByArticleId($article->id));

        $similarArticles = $this->articles->getSimilar($article->id, self::SIMILAR_LIMIT);

        $this->view->render('pages/article.tpl', [
            'title' => $article->name . ' — Blogy.',
            'article' => $article,
            'similarArticles' => $similarArticles,
        ]);
    }
}
