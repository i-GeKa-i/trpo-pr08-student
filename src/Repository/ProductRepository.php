<?php

declare(strict_types=1);

namespace Shop\Repository;

use RuntimeException;
use Shop\Model\Category;
use Shop\Model\Product;

final class ProductRepository
{
    private array $categories = [];
    private array $products = [];

    public function __construct(string $productsFile, string $categoriesFile)
    {
        foreach ($this->readRows($categoriesFile) as $row) {
            $id = $row['id'] ?? null;
            $name = $row['name'] ?? null;
            if (!is_int($id) || $id < 1 || isset($this->categories[$id])
                || !is_string($name) || trim($name) === '') {
                throw new RuntimeException('Некорректная категория в наборе данных.');
            }

            $this->categories[$id] = new Category($id, $name);
        }

        foreach ($this->readRows($productsFile) as $row) {
            $id = $row['id'] ?? null;
            $name = $row['name'] ?? null;
            $price = $row['price'] ?? null;
            $categoryId = $row['category_id'] ?? null;
            $stock = $row['stock'] ?? null;
            if (!is_int($id) || $id < 1 || isset($this->products[$id])
                || !is_string($name) || trim($name) === ''
                || !is_int($price) || $price < 0
                || !is_int($categoryId) || !isset($this->categories[$categoryId])
                || !is_int($stock) || $stock < 0) {
                throw new RuntimeException('Некорректный товар в наборе данных.');
            }

            $this->products[$id] = new Product($id, $name, $price, $this->categories[$categoryId], $stock);
        }
    }

    public function all(): array
    {
        return array_values($this->products);
    }

    public function categories(): array
    {
        return $this->categories;
    }

    public function find(int $id): ?Product
    {
        return $this->products[$id] ?? null;
    }

    private function readRows(string $file): array
    {
        $json = @file_get_contents($file);
        if ($json === false) {
            throw new RuntimeException('Не удалось прочитать ' . basename($file) . '.');
        }

        $rows = json_decode($json, flags: JSON_THROW_ON_ERROR);
        if (!is_array($rows)) {
            throw new RuntimeException('Ожидался список записей в ' . basename($file) . '.');
        }

        return array_map(static function (mixed $row) use ($file): array {
            if (!$row instanceof \stdClass) {
                throw new RuntimeException('Некорректная запись в ' . basename($file) . '.');
            }

            return (array) $row;
        }, $rows);
    }
}
