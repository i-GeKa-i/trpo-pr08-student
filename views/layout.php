<?php
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?> · Полка</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
    <header class="site-header">
        <div class="frame header-content">
            <a class="brand" href="/catalog">Полка</a>
            <nav aria-label="Основная навигация">
                <a href="/catalog"<?= $view === 'catalog' ? ' aria-current="page"' : '' ?>>Каталог</a>
            </nav>
        </div>
    </header>
    <main class="frame">
        <?php require __DIR__ . '/' . $view . '.php'; ?>
    </main>
</body>
</html>
