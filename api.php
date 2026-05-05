<?php

header('Content-Type: application/json');

$id = $_GET['id'] ?? null;


if ($id === null) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Параметр id обязателен'
    ]);
    exit;
}


sleep(rand(10, 50) / 1000);


http_response_code(200);
echo json_encode([
    'status' => 'success',
    'id' => (int)$id,
    'timestamp' => time(),
    'message' => 'Данные успешно получены'
]);
