<?php

declare(strict_types=1);

abstract class Controller
{
    /**
     * Render sebuah view dengan layout.
     *
     * @param string $view   Nama file view relatif terhadap app/Views/ (tanpa .php)
     * @param array  $data   Variabel yang akan di-extract ke dalam view
     * @param string $layout Nama file layout (default: layouts/main)
     */
    protected function view(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        $data['baseUrl'] = $this->baseUrl();
        extract($data, EXTR_SKIP);

        $viewFile = __DIR__ . '/../app/Views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View tidak ditemukan: {$view}");
        }

        // Render konten view ke buffer
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Render layout dengan konten
        require __DIR__ . '/../app/Views/' . $layout . '.php';
    }

    protected function redirect(string $url): void
    {
        $location = preg_match('#^https?://#i', $url)
            ? $url
            : $this->url($url);

        header('Location: ' . $location);
        exit;
    }

    protected function baseUrl(): string
    {
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $basePath = str_replace('\\', '/', dirname($scriptName));
        $basePath = $basePath === '/' ? '' : rtrim($basePath, '/');

        return $basePath;
    }

    protected function url(string $path = '/'): string
    {
        $base = $this->baseUrl();
        $normalizedPath = '/' . ltrim($path, '/');

        return $base . $normalizedPath;
    }
}
