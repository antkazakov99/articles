<?php

declare(strict_types=1);

use Articles\Controller\HomeController;
use Articles\Database;
use Articles\Repository\ArticleRepository;
use Articles\Repository\CategoryRepository;
use Articles\Router;
use Articles\View;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

$db = Database::fromEnv();
$categoryRepository = new CategoryRepository($db);
$articleRepository = new ArticleRepository($db);
$view = new View($root . '/templates', $root . '/storage/templates_c');

$homeController = new HomeController($categoryRepository, $articleRepository, $view);

$router = new Router(static fn () => $view->notFound());

$registerRoutes = require $root . '/config/routes.php';
$registerRoutes($router, $homeController);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
