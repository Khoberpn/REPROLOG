<?php
declare(strict_types=1);

namespace Reprolog\Core;

use RuntimeException;

/**
 * Lightweight, robust native PHP View engine with layouts, sections, and partials.
 */
class View
{
    private string $viewsPath;
    private ?string $layout = null;
    private array $layoutData = [];
    private array $sections = [];
    private ?string $currentSection = null;

    public function __construct()
    {
        $this->viewsPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views';
    }

    public static function render(string $template, array $data = []): string
    {
        $view = new self();
        return $view->renderTemplate($template, $data);
    }

    public function renderTemplate(string $template, array $data = []): string
    {
        $templateFile = $this->viewsPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $template) . '.php';
        if (!file_exists($templateFile)) {
            throw new RuntimeException("View template not found: {$templateFile}");
        }

        extract($data);
        ob_start();
        require $templateFile;
        $content = ob_get_clean();

        if ($this->layout !== null) {
            $layoutFile = $this->viewsPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $this->layout) . '.php';
            if (!file_exists($layoutFile)) {
                throw new RuntimeException("Layout template not found: {$layoutFile}");
            }

            $mergedData = array_merge($this->layoutData, $data, [
                'content' => $content,
            ]);
            extract($mergedData);

            ob_start();
            require $layoutFile;
            return ob_get_clean();
        }

        return $content;
    }

    public function layout(string $layout, array $data = []): void
    {
        $this->layout = $layout;
        $this->layoutData = $data;
    }

    public function partial(string $partial, array $data = []): string
    {
        $partialFile = $this->viewsPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $partial) . '.php';
        if (!file_exists($partialFile)) {
            throw new RuntimeException("Partial template not found: {$partialFile}");
        }

        extract($data);
        ob_start();
        require $partialFile;
        return ob_get_clean();
    }

    public function startSection(string $name): void
    {
        $this->currentSection = $name;
        ob_start();
    }

    public function endSection(): void
    {
        if ($this->currentSection === null) {
            throw new RuntimeException('No section currently started');
        }
        $this->sections[$this->currentSection] = ob_get_clean();
        $this->currentSection = null;
    }

    public function yieldSection(string $name, string $default = ''): string
    {
        return $this->sections[$name] ?? $default;
    }
}
