<?php

declare(strict_types=1);

namespace Shop;

use Shop\Controller\CatalogController;

final class Router
{
    public function __construct(private readonly CatalogController $catalog) {}

    public function dispatch(string $path, array $query): void
    {
        if ($path === '/') {
            header('Location: /catalog');
            return;
        }

        if ($path === '/catalog') {
            $this->catalog->index($query);
            return;
        }

        if (preg_match('~^/catalog/([1-9][0-9]*)$~D', $path, $matches)) {
            $id = filter_var($matches[1], FILTER_VALIDATE_INT);
            if ($id !== false) {
                $this->catalog->show($id);
                return;
            }
        }

        CatalogController::error(404, 'Страница не найдена', 'Проверьте адрес или вернитесь в каталог.');
    }
}
