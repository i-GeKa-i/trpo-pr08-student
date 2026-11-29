<?php

declare(strict_types=1);

namespace Shop\Controller;

use Shop\Model\Product;
use Shop\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(private readonly ProductRepository $repository) {}

    public function index(array $query): void
    {
        $category = $query['category'] ?? '';
        $categoryId = $category === ''
            ? null
            : (int) filter_var($category, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $sort = ($query['sort'] ?? '') === 'price' ? 'price' : 'name';
        $categories = $this->repository->categories();
        $products = $this->repository->all();

        if ($categoryId !== null) {
            $products = array_filter(
                $products,
                static fn (Product $product): bool => $product->category->id === $categoryId
            );
        }

        $compare = $sort === 'price'
            ? static fn (Product $a, Product $b): int => $a->price <=> $b->price
            : static fn (Product $a, Product $b): int => strnatcmp($a->name, $b->name);
        usort($products, static fn (Product $a, Product $b): int => $compare($a, $b) ?: $a->id <=> $b->id);

        $productCount = count($products);
        $unknownCategory = $categoryId !== null && !isset($categories[$categoryId]);
        self::render('catalog', 'Каталог товаров', compact(
            'categories', 'products', 'productCount', 'unknownCategory', 'categoryId', 'sort'
        ));
    }

    public function show(int $id): void
    {
        $product = $this->repository->find($id);
        if ($product === null) {
            self::error(404, 'Товар не найден', 'В каталоге нет товара с таким номером.');
            return;
        }

        self::render('product', $product->name, ['product' => $product]);
    }

    public static function error(int $status, string $title, string $message): void
    {
        http_response_code($status);
        self::render('error', $title, ['message' => $message]);
    }

    private static function render(string $view, string $title, array $data): void
    {
        extract($data, EXTR_SKIP);
        require dirname(__DIR__, 2) . '/views/layout.php';
    }
}
