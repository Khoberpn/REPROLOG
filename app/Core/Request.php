<?php
declare(strict_types=1);

namespace Reprolog\Core;

/**
 * HTTP Request representation handling inputs, headers, and method spoofing.
 */
class Request
{
    private string $method;
    private string $uri;
    private string $path;
    private array $query;
    private array $data;
    private array $server;

    public function __construct()
    {
        $this->server = $_SERVER;
        $this->query = $_GET;
        
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }
        $this->method = $method;

        $rawUri = $_SERVER['REQUEST_URI'] ?? '/';
        $parts = parse_url($rawUri);
        $this->uri = $rawUri;
        $rawPath = $parts['path'] ?? '/';

        // Adjust path if hosted in subdirectory
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $baseDir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');
        if ($baseDir !== '' && str_starts_with($rawPath, $baseDir)) {
            $rawPath = substr($rawPath, strlen($baseDir));
        }
        $this->path = '/' . ltrim($rawPath ?: '/', '/');

        // Parse inputs
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (str_contains($contentType, 'application/json')) {
            $rawBody = file_get_contents('php://input');
            $jsonData = json_decode($rawBody, true);
            $this->data = is_array($jsonData) ? $jsonData : [];
        } else {
            $this->data = $_POST;
        }
    }

    public function method(): string
    {
        return $this->method;
    }

    public function uri(): string
    {
        return $this->uri;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function query(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return $this->query;
        }
        return $this->query[$key] ?? $default;
    }

    public function input(?string $key = null, mixed $default = null): mixed
    {
        if ($key === null) {
            return array_merge($this->query, $this->data);
        }
        return $this->data[$key] ?? $this->query[$key] ?? $default;
    }

    public function all(): array
    {
        return array_merge($this->query, $this->data);
    }

    public function isAjax(): bool
    {
        return (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') ||
            str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
    }
}
