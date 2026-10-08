<?php
/**
 * App\Core\View
 * Renders views with escaping + shared data (base layout).
 */
namespace App\Core;

class View
{
    /** Render a view file into a variable. */
    public static function render(string $view, array $data = []): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        include VIEWS_PATH . '/' . $view . '.php';
        return (string)ob_get_clean();
    }

    /** Render full page inside a layout. */
    public static function page(string $view, array $data = [], string $layout = 'layouts/main'): string
    {
        $content = self::render($view, $data);
        return self::render($layout, array_merge($data, ['content' => $content]));
    }

    /** Escape output (XSS protection). */
    public static function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }
}