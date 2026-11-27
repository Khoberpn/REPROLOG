<?php
declare(strict_types=1);

namespace Reprolog\Controllers;

use Reprolog\Core\Request;
use Reprolog\Core\View;

/**
 * Documentation & Scientific Methodology Controller
 */
class DocsController
{
    public function index(Request $request): string
    {
        return View::render('docs/index', [
            'title' => 'Documentation & Scientific Methodology — REPROLOG',
        ]);
    }
}
