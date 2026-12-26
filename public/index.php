<?php

declare(strict_types=1);

use Articles\Database;
use Articles\Router;
use Articles\View;

require_once dirname(__DIR__) . '/vendor/autoload.php';

$root = dirname(__DIR__);

$db = Database::fromEnv();
$view = new View($root . '/templates', $root . '/storage/templates_c');
$router = new Router(static fn () => $view->notFound());

$registerRoutes = require $root . '/config/routes.php';
$registerRoutes($router, $db, $view);

$router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $_SERVER['REQUEST_URI'] ?? '/');
