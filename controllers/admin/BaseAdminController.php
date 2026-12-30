<?php
declare(strict_types=1);

abstract class BaseAdminController
{
    protected function render(string $view, array $data = []): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require PROJECT_ROOT . '/views/admin/' . $view . '.php';
            $content = ob_get_clean();
        } catch (Throwable $exception) {
            ob_end_clean();
            throw $exception;
        }
        require PROJECT_ROOT . '/views/admin/layouts/main.php';
    }
}