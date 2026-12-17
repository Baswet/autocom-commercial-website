<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    /** Render views/$name.php inside a layout. Templates must escape with e(). */
    public static function render(string $name, array $data = [], ?string $layout = null): void
    {
        $layout ??= str_starts_with($name, 'admin/') ? 'layouts/admin' : 'layouts/public';
        $content = self::partial($name, $data);
        if ($layout === 'none') {
            echo $content;
            return;
        }
        echo self::partial($layout, $data + ['content' => $content]);
        unset($_SESSION['_old'], $_SESSION['_errors']);
    }

    public static function partial(string $name, array $data = []): string
    {
        $file = BASE_PATH . '/views/' . $name . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: $name");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
