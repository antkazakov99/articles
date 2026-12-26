<?php

declare(strict_types=1);

namespace Articles;

final class Router
{
    /** @var array<int, array{method: string, segments: string[], handler: callable}> */
    private array $routes = [];

    /** @var callable */
    private $notFoundHandler;

    public function __construct(callable $notFoundHandler)
    {
        $this->notFoundHandler = $notFoundHandler;
    }

    public function get(string $pattern, callable $handler): void
    {
        $this->routes[] = [
            'method' => 'GET',
            'segments' => $this->splitPath($pattern),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $pathSegments = $this->splitPath($path);
        $method = strtoupper($method);

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $params = $this->match($route['segments'], $pathSegments);
            if ($params !== null) {
                ($route['handler'])(...$params);
                return;
            }
        }

        ($this->notFoundHandler)();
    }

    /**
     * @return string[]
     */
    private function splitPath(string $path): array
    {
        $trimmed = trim($path, '/');
        return $trimmed === '' ? [] : explode('/', $trimmed);
    }

    /**
     * @param string[] $routeSegments
     * @param string[] $pathSegments
     * @return array<string, string>|null
     */
    private function match(array $routeSegments, array $pathSegments): ?array
    {
        if (count($routeSegments) !== count($pathSegments)) {
            return null;
        }

        $params = [];
        foreach ($routeSegments as $i => $segment) {
            $value = $pathSegments[$i];

            if (str_starts_with($segment, '{') && str_ends_with($segment, '}')) {
                $name = substr($segment, 1, -1);
                $params[$name] = rawurldecode($value);
                continue;
            }

            if ($segment !== $value) {
                return null;
            }
        }

        return $params;
    }
}
