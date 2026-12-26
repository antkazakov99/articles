<?php

declare(strict_types=1);

namespace Articles;

use Smarty\Smarty;

final class View
{
    private Smarty $smarty;

    public function __construct(string $templatesDir, string $compileDir)
    {
        $this->smarty = new Smarty();
        $this->smarty->setTemplateDir($templatesDir);
        $this->smarty->setCompileDir($compileDir);
        $this->smarty->setEscapeHtml(true);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function render(string $template, array $data = [], int $statusCode = 200): void
    {
        http_response_code($statusCode);

        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }

        $this->smarty->display($template);
    }

    public function notFound(string $message = 'Page not found'): void
    {
        $this->render('pages/404.tpl', [
            'title' => '404 — Not Found',
            'message' => $message,
        ], 404);
    }
}
