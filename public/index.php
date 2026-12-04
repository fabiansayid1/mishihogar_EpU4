<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . '/../src/loader.php';

use App\FrontController;

$frontController = new FrontController();
$frontController->dispatch();
