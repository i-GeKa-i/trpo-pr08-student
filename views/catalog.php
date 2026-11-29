<section class="intro">
    <h1>Каталог товаров</h1>
</section>

<form method="get" action="/catalog" class="filters" aria-label="Фильтры каталога">
    <label>
        Категория
        <select name="category">
            <option value=""<?= $categoryId === null ? ' selected' : '' ?>>Все категории</option>
            <?php if ($unknownCategory): ?>
                <option value="<?= $categoryId ?>" selected>Неизвестная категория</option>
            <?php endif; ?>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category->id ?>"<?= $category->id === $categoryId ? ' selected' : '' ?>><?= $escape($category->name) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>
        Сортировка
        <select name="sort">
            <option value="name"<?= $sort === 'name' ? ' selected' : '' ?>>По названию</option>
            <option value="price"<?= $sort === 'price' ? ' selected' : '' ?>>Сначала дешевле</option>
        </select>
    </label>
    <button class="button" type="submit">Применить</button>
</form>

<section aria-labelledby="results-heading">
    <div class="results-heading">
        <h2 id="results-heading">Результаты</h2>
        <p>Найдено: <?= $productCount ?></p>
    </div>
    <?php if ($products === []): ?>
        <div class="panel">
            <h3>Товары не найдены</h3>
            <p>Выберите другую категорию или откройте весь каталог.</p>
            <a class="button" href="/catalog">Показать все товары</a>
        </div>
    <?php else: ?>
        <ul class="product-grid">
            <?php foreach ($products as $product): ?>
                <li class="product-card">
                    <p class="category"><?= $escape($product->category->name) ?></p>
                    <h3><a href="/catalog/<?= $product->id ?>"><?= $escape($product->name) ?></a></h3>
                    <div class="product-summary">
                        <strong class="price"><?= $product->formattedPrice() ?></strong>
                        <?php if ($product->stock > 0): ?>
                            <span class="stock"><?= $product->stock ?> шт. в наличии</span>
                        <?php else: ?>
                            <span class="stock stock-empty">Нет в наличии</span>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
