<?php

declare(strict_types=1);

use Articles\Router;
use Articles\View;

return static function (Router $router, View $view): void {
    $router->get('/', static function () use ($view): void {
        $view->render('pages/index.tpl', ['title' => 'Home']);
    });
};
