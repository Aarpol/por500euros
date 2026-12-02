<?php

declare(strict_types=1);

namespace App;

final class Router
{
    /** @var array<int, array{method:string, pattern:string, handler:callable|array}> */
    private array $routes = [];

    public function get(string $pattern, callable|array $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    public function add(string $method, string $pattern, callable|array $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $path): void
    {
        $path = '/' . trim($path, '/');
        if ($path === '//') {
            $path = '/';
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $regex = $this->patternToRegex($route['pattern']);
            if (preg_match($regex, $path, $matches) !== 1) {
                continue;
            }

            $params = array_filter(
                $matches,
                static fn ($key) => is_string($key),
                ARRAY_FILTER_USE_KEY
            );

            $handler = $route['handler'];
            if (is_array($handler) && is_string($handler[0])) {
                $class = $handler[0];
                $instance = new $class();
                $handler = [$instance, $handler[1]];
            }

            $handler(...array_values($params));
            return;
        }

        http_response_code(404);
        view('pages/404', ['title' => 'Página no encontrada'], 'layout');
    }

    private function patternToRegex(string $pattern): string
    {
        $pattern = '/' . trim($pattern, '/');
        $regex = preg_replace_callback(
            '#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#',
            static fn (array $m): string => '(?P<' . $m[1] . '>[^/]+)',
            $pattern
        );

        return '#^' . $regex . '$#';
    }
}
