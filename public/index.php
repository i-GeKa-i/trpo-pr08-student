<?php

declare(strict_types=1);

use Shop\Controller\CatalogController;
use Shop\Repository\ProductRepository;
use Shop\Router;

$path = explode('?', $_SERVER['REQUEST_URI'] ?? '/', 2)[0];
if (PHP_SAPI === 'cli-server' && $path === '/styles.css') {
    return false;
}

require dirname(__DIR__) . '/bootstrap.php';

$dataset = dirname(__DIR__) . '/dataset';
try {
    $repository = new ProductRepository($dataset . '/products.json', $dataset . '/categories.json');
} catch (RuntimeException | JsonException $error) {
    error_log($error->getMessage());
    CatalogController::error(500, 'Каталог недоступен', 'Не удалось загрузить данные. Попробуйте обновить страницу позже.');
    return;
}

$router = new Router(new CatalogController($repository));
$router->dispatch($path, $_GET);
