<?php

declare(strict_types=1);

function requireCondition(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

function request(string $url, int $status): string
{
    $context = stream_context_create(['http' => [
        'follow_location' => 0,
        'ignore_errors' => true,
        'timeout' => 5,
    ]]);
    $response = @fopen($url, 'rb', false, $context);
    if ($response === false) {
        throw new RuntimeException("Нет ответа от $url. Запустите сервер по README.");
    }

    $headers = stream_get_meta_data($response)['wrapper_data'];
    $body = stream_get_contents($response);
    fclose($response);

    requireCondition(str_starts_with($headers[0] ?? '', "HTTP/1.1 $status "), "$url: ожидался HTTP $status");
    requireCondition(!preg_match('/\b(?:Warning|Notice|Deprecated|Fatal error)\b/', $body), "$url: ошибка PHP в ответе");
    if ($status === 302) {
        requireCondition(in_array('Location: /catalog', $headers, true), 'Ожидался переход в каталог.');
    }

    return $body;
}

$baseUrl = rtrim($argv[1] ?? 'http://127.0.0.1:8000', '/');
$dataset = dirname(__DIR__) . '/dataset';
$caseFile = fopen($dataset . '/catalog_cases.csv', 'rb');
$rows = json_decode(file_get_contents($dataset . '/products.json'), true, flags: JSON_THROW_ON_ERROR);

try {
    if (fread($caseFile, 3) !== "\xEF\xBB\xBF") {
        rewind($caseFile);
    }
    $header = fgetcsv($caseFile, separator: ';', escape: '');
    requireCondition($header === ['case', 'category', 'sort', 'expected_min'], 'Неверный заголовок CSV.');

    while (($caseRow = fgetcsv($caseFile, separator: ';', escape: '')) !== false) {
        [$case, $category, $sort, $minimum] = $caseRow;
        $query = http_build_query(['category' => $category, 'sort' => $sort]);
        $html = request("$baseUrl/catalog?$query", 200);
        preg_match_all('~href="/catalog/(\d+)"~', $html, $matches);
        $actual = array_map('intval', $matches[1]);

        $expected = [];
        foreach ($rows as $row) {
            if ($category === '' || $row['category_id'] === (int) $category) {
                $expected[$row['id']] = $row[$sort];
            }
        }
        ksort($expected);
        asort($expected, $sort === 'price' ? SORT_NUMERIC : SORT_NATURAL);

        requireCondition($actual === array_keys($expected), "$case: неверный список или порядок товаров.");
        requireCondition(count($actual) >= (int) $minimum, "$case: результат меньше минимума из CSV.");
        requireCondition(str_contains($html, 'value="' . $sort . '" selected'), "$case: сортировка не выбрана в форме.");
        requireCondition($actual !== [] || str_contains($html, 'Товары не найдены'), "$case: отсутствует сообщение о пустом списке.");
        printf("%s: %d товаров, OK\n", $case, count($actual));
    }
} finally {
    fclose($caseFile);
}

request("$baseUrl/", 302);
$detail = request("$baseUrl/catalog/4", 200);
foreach (['Продукт 4', 'Книги', "930\u{00A0}₽", '1 шт. в наличии', 'Артикул'] as $text) {
    requireCondition(str_contains($detail, $text), "Карточка товара: отсутствует $text.");
}
requireCondition(str_contains(request("$baseUrl/catalog/11", 200), 'Нет в наличии'), 'Не показано отсутствие товара.');
requireCondition(str_contains(request("$baseUrl/catalog/999", 404), 'Товар не найден'), 'Нет сообщения о неизвестном товаре.');
requireCondition(str_contains(request("$baseUrl/catalog?category%5B%5D=1", 200), 'Товары не найдены'), 'Неверная обработка категории-массива.');
request("$baseUrl/catalog/99999999999999999999", 404);
request("$baseUrl/dataset/products.json", 404);
requireCondition(str_contains(request("$baseUrl/styles.css", 200), '.product-grid'), 'Стили каталога не загрузились.');

echo "Карточки, маршруты и обработка ошибок: OK\n";
