<?php

declare(strict_types=1);

use Articles\Controller\HomeController;
use Articles\Router;

return static function (Router $router, HomeController $homeController): void {
    $router->get('/', $homeController->index(...));
};
