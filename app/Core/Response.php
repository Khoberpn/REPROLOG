<?php
declare(strict_types=1);

namespace Reprolog\Core;

/**
 * HTTP Response abstraction for HTML, JSON, and file downloads.
 */
class Response
{
    private int $statusCode = 200;
    private array $headers = [];
    private ?string $body = null;

    public function setStatusCode(int $code): self
    {
        $this->statusCode = $code;
        return $this;
    }

    public function header(string $name, string $value): self
    {
        $this->headers[$name] = $value;
        return $this;
    }

    public function json(mixed $data, int $status = 200): self
    {
        $this->statusCode = $status;
        $this->header('Content-Type', 'application/json; charset=utf-8');
        $this->body = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        return $this;
    }

    public function html(string $html, int $status = 200): self
    {
        $this->statusCode = $status;
        $this->header('Content-Type', 'text/html; charset=utf-8');
        $this->body = $html;
        return $this;
    }

    public function download(string $content, string $filename, string $contentType = 'application/octet-stream'): self
    {
        $this->header('Content-Type', $contentType);
        $this->header('Content-Disposition', 'attachment; filename="' . addslashes($filename) . '"');
        $this->header('Content-Length', (string)strlen($content));
        $this->header('Cache-Control', 'no-cache, must-revalidate');
        $this->header('Pragma', 'no-cache');
        $this->body = $content;
        return $this;
    }

    public function send(): void
    {
        if (!headers_sent()) {
            http_response_code($this->statusCode);
            foreach ($this->headers as $name => $value) {
                header("{$name}: {$value}");
            }
        }

        if ($this->body !== null) {
            echo $this->body;
        }
        exit;
    }
}
