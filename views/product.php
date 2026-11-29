<a class="back" href="/catalog">← Вернуться в каталог</a>
<article class="panel product-detail">
    <p class="category"><?= $escape($product->category->name) ?></p>
    <h1><?= $escape($product->name) ?></h1>
    <dl>
        <div>
            <dt>Цена</dt>
            <dd class="price"><?= $product->formattedPrice() ?></dd>
        </div>
        <div>
            <dt>Наличие</dt>
            <dd>
                <?php if ($product->stock > 0): ?>
                    <span class="stock"><?= $product->stock ?> шт. в наличии</span>
                <?php else: ?>
                    <span class="stock stock-empty">Нет в наличии</span>
                <?php endif; ?>
            </dd>
        </div>
        <div>
            <dt>Артикул</dt>
            <dd><?= $product->id ?></dd>
        </div>
    </dl>
</article>
