<?php

declare(strict_types=1);

use Articles\Controller\ArticleController;
use Articles\Controller\CategoryController;
use Articles\Controller\HomeController;
use Articles\Database;
use Articles\Repository\ArticleRepository;
use Articles\Repository\CategoryRepository;
use Articles\Router;
use Articles\View;

return static function (Router $router, Database $db, View $view): void {
    $categories = new CategoryRepository($db);
    $articles = new ArticleRepository($db);

    $router->get('/', static function () use ($categories, $articles, $view): void {
        (new HomeController($categories, $articles, $view))->index();
    });

    $router->get('/category/{slug}', static function (string $slug) use ($categories, $articles, $view): void {
        (new CategoryController($categories, $articles, $view))->show($slug);
    });

    $router->get('/article/{slug}', static function (string $slug) use ($articles, $categories, $view): void {
        (new ArticleController($articles, $categories, $view))->show($slug);
    });
};
