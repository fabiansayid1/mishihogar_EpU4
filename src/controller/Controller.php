<?php
declare(strict_types=1);

namespace App\controller;

abstract class Controller
{
    protected function render(string $viewPath, array $data = []): void
    {
        extract($data);
        $baseView = __DIR__ . '/../../view/';
        require $baseView . 'static/header.php';
        require $baseView . 'static/navigator.php';
        require $baseView . $viewPath . '.php';
        require $baseView . 'static/footer.php';
    }

    protected function redirect(string $route): void
    {
        header("Location: index.php?route=" . $route);
        exit;
    }

    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $_SESSION['flash_error'] = 'Debes iniciar sesión para acceder a esta sección.';
            $this->redirect('login');
        }
    }
}
