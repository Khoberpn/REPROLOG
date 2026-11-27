<?php
declare(strict_types=1);

namespace Reprolog\Core;

use Reprolog\Helpers\Security;
use Throwable;

/**
 * Route manager handling HTTP route matching, route parameters,
 * CSRF middleware validation, and controller dispatching.
 */
class Router
{
    private array $routes = [];

    public function get(string $path, array|callable $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }

    public function post(string $path, array|callable $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }

    public function put(string $path, array|callable $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }

    public function delete(string $path, array|callable $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }

    private function addRoute(string $method, string $path, array|callable $handler): void
    {
        $normalizedPath = '/' . trim($path, '/');
        // Convert route pattern: /experiments/{id} -> #^/experiments/(?P<id>[a-zA-Z0-9_-]+)$#
        $regex = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $normalizedPath);
        $regex = '#^' . $regex . '$#';

        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $normalizedPath,
            'regex' => $regex,
            'handler' => $handler,
        ];
    }

    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $path = '/' . trim($request->path(), '/');

        // Verify CSRF token on state-changing requests unless exempted
        if (in_array($method, ['POST', 'PUT', 'DELETE', 'PATCH'], true)) {
            $token = $request->input('_csrf_token') ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
            if (!Security::validateCsrfToken($token)) {
                if ($request->isAjax()) {
                    (new Response())->json([
                        'success' => false,
                        'error' => 'Invalid or missing CSRF token. Please refresh the page and try again.',
                    ], 403)->send();
                } else {
                    flash('danger', 'Security validation failed (CSRF token expired). Please try your request again.');
                    redirect($_SERVER['HTTP_REFERER'] ?? '/');
                }
            }
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            if (preg_match($route['regex'], $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $value) {
                    if (is_string($key)) {
                        $params[$key] = $value;
                    }
                }

                try {
                    $handler = $route['handler'];
                    if (is_callable($handler)) {
                        $result = call_user_func($handler, $request, $params);
                    } elseif (is_array($handler) && count($handler) === 2) {
                        [$controllerClass, $methodName] = $handler;
                        $controller = new $controllerClass();
                        $result = $controller->$methodName($request, $params);
                    } else {
                        throw new \RuntimeException('Invalid route handler specified.');
                    }

                    if ($result instanceof Response) {
                        $result->send();
                    } elseif (is_string($result)) {
                        (new Response())->html($result)->send();
                    } elseif (is_array($result)) {
                        (new Response())->json($result)->send();
                    }
                    return;
                } catch (Throwable $e) {
                    $this->handleException($e, $request);
                    return;
                }
            }
        }

        // No route matched
        $this->handleNotFound($request);
    }

    private function handleNotFound(Request $request): void
    {
        if ($request->isAjax()) {
            (new Response())->json([
                'success' => false,
                'error' => 'Resource not found (404)',
            ], 404)->send();
        } else {
            $html = View::render('errors/404', [
                'title' => 'Page Not Found — REPROLOG',
                'path' => $request->path(),
            ]);
            (new Response())->html($html, 404)->send();
        }
    }

    private function handleException(Throwable $e, Request $request): void
    {
        error_log('REPROLOG Exception: ' . $e->getMessage() . "\n" . $e->getTraceAsString());

        if ($request->isAjax()) {
            (new Response())->json([
                'success' => false,
                'error' => app_config('env') === 'development' ? $e->getMessage() : 'An internal scientific ledger error occurred.',
            ], 500)->send();
        } else {
            $html = View::render('errors/500', [
                'title' => 'System Error — REPROLOG',
                'message' => app_config('env') === 'development' ? $e->getMessage() : 'An internal processing error occurred.',
                'trace' => app_config('env') === 'development' ? $e->getTraceAsString() : null,
            ]);
            (new Response())->html($html, 500)->send();
        }
    }
}
