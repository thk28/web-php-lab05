<?php

session_start();

ini_set('display_errors', '0');
error_reporting(0);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/Core/helpers.php';

use App\Core\Router;
use App\Controllers\HomeController;
use App\Controllers\HealthController;
use App\Controllers\CustomerController;
use App\Controllers\OrderController;

try {
    $router = new Router();

    $router->get('/', [HomeController::class, 'index']);
    $router->get('/health', [HealthController::class, 'index']);

    $router->get('/customers', [CustomerController::class, 'index']);
    $router->get('/customers/create', [CustomerController::class, 'create']);
    $router->post('/customers/store', [CustomerController::class, 'store']);
    $router->get('/customers/edit', [CustomerController::class, 'edit']);
    $router->post('/customers/update', [CustomerController::class, 'update']);
    $router->post('/customers/delete', [CustomerController::class, 'delete']);

    $router->get('/orders', [OrderController::class, 'index']);
    $router->get('/orders/create', [OrderController::class, 'create']);
    $router->post('/orders/store', [OrderController::class, 'store']);
    $router->get('/orders/edit', [OrderController::class, 'edit']);
    $router->post('/orders/update', [OrderController::class, 'update']);
    $router->post('/orders/delete', [OrderController::class, 'delete']);

    $router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (\Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    view('errors/500');
    exit;
}
