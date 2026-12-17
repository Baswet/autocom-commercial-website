<?php
declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];

    public function get(string $pattern, callable|array $handler): void
    {
        $this->routes[] = ['GET', $pattern, $handler];
    }

    public function post(string $pattern, callable|array $handler): void
    {
        $this->routes[] = ['POST', $pattern, $handler];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $path = rawurldecode($path);
        if ($path !== '/' && str_ends_with($path, '/')) {
            redirect(rtrim($path, '/'), 301);
        }
        $allowed = false;
        foreach ($this->routes as [$m, $pattern, $handler]) {
            $regex = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[A-Za-z0-9-]+)', $pattern) . '$#';
            if (!preg_match($regex, $path, $match)) {
                continue;
            }
            $allowed = true;
            if ($m !== $method && !($m === 'GET' && $method === 'HEAD')) {
                continue;
            }
            if ($method === 'POST' && !Csrf::check()) {
                http_response_code(419);
                View::render('pages/error', ['meta' => ['title' => 'Session expired', 'noindex' => true], 'code' => 419, 'title' => 'Session expired', 'message' => 'Your form session expired. Please go back, refresh the page and try again.']);
                return;
            }
            $params = array_filter($match, 'is_string', ARRAY_FILTER_USE_KEY);
            if (is_array($handler)) {
                [$class, $fn] = $handler;
                (new $class())->$fn(...array_values($params));
            } else {
                $handler(...array_values($params));
            }
            return;
        }
        if ($allowed) {
            http_response_code(405);
            header('Allow: GET, POST');
            echo 'Method not allowed';
            return;
        }
        self::notFound();
    }

    public static function notFound(): never
    {
        http_response_code(404);
        View::render('pages/error', ['meta' => ['title' => 'Page not found', 'noindex' => true], 'code' => 404, 'title' => 'Page not found', 'message' => 'We couldn’t find that page. It may have moved, or the product may no longer be listed.']);
        exit;
    }
}
