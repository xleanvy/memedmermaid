<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\NewsApi;

header('Content-Type: application/json; charset=utf-8');

try {
    $newsApi = new NewsApi();

    $country = $_GET['country'] ?? 'us';
    $pageSize = isset($_GET['pageSize']) ? (int) $_GET['pageSize'] : 10;

    $articles = $newsApi->fetchNews($country, $pageSize);

    echo json_encode([
        'success' => true,
        'total' => count($articles),
        'articles' => $articles
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

} catch (\Throwable $error) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $error->getMessage()
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}