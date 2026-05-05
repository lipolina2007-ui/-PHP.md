<?php

function sendRequest($id) {
    $url = "http://localhost/api.php?id=" . $id;

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5); // Таймаут 5 секунд

    $start = microtime(true);
    $response = curl_exec($ch);
    $end = microtime(true);

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [
        'http_code' => $httpCode,
        'execution_time' => $end - $start
    ];
}

function runLoadTest($iterations) {
    echo "Запуск нагрузочного теста: {$iterations} запросов\n";
    echo str_repeat("-", 50) . "\n";

    $totalTime = 0;
    $errorCount = 0;
    $executionTimes = [];

    for ($i = 1; $i <= $iterations; $i++) {
        $result = sendRequest($i);

        $totalTime += $result['execution_time'];
        $executionTimes[] = $result['execution_time'];

        if ($result['http_code'] !== 200) {
            $errorCount++;
        }
    }

    $averageTime = $totalTime / $iterations;

    echo "РЕЗУЛЬТАТЫ ТЕСТА:\n";
    echo "Общее время выполнения: " . number_format($totalTime, 4) . " сек.\n";
    echo "Среднее время на запрос: " . number_format($averageTime, 4) . " сек.\n";
    echo "Количество ошибок: {$errorCount}\n";

    echo "Минимальное время: " . number_format(min($executionTimes), 4) . " сек.\n";
    echo "Максимальное время: " . number_format(max($executionTimes), 4) . " сек.\n";
    echo "Стандартное отклонение: " .
        number_format(sqrt(array_sum(array_map(function($t) use ($averageTime) {
            return pow($t - $averageTime, 2);
        }, $executionTimes)) / $iterations), 4) . " сек.\n\n";
}

runLoadTest(50);
runLoadTest(100);
