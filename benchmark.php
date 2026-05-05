<?php

function findPrimesNaive($n) {
    $primes = [];

    for ($i = 2; $i <= $n; $i++) {
        $isPrime = true;

        for ($j = 2; $j < $i; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }

        if ($isPrime) {
            $primes[] = $i;
        }
    }

    return $primes;
}


function findPrimesOptimized($n) {
    $primes = [];

    for ($i = 2; $i <= $n; $i++) {
        $isPrime = true;
        $limit = (int)sqrt($i);

        for ($j = 2; $j <= $limit; $j++) {
            if ($i % $j == 0) {
                $isPrime = false;
                break;
            }
        }

        if ($isPrime) {
            $primes[] = $i;
        }
    }

    return $primes;
}

$N = 10000;
$iterations = 10;

$naiveTimes = [];
$optimizedTimes = [];

echo "Запуск бенчмарка: поиск простых чисел от 1 до {$N}\n";
echo "Количество итераций: {$iterations}\n\n";

echo "Тестирование наивного алгоритма...\n";
for ($i = 0; $i < $iterations; $i++) {
    $start = microtime(true);
    $result = findPrimesNaive($N);
    $end = microtime(true);

    $executionTime = $end - $start;
    $naiveTimes[] = $executionTime;

    echo "Итерация " . ($i + 1) . ": " . number_format($executionTime, 4) . " сек.\n";
}

echo "\nТестирование оптимизированного алгоритма...\n";
for ($i = 0; $i < $iterations; $i++) {
    $start = microtime(true);
    $result = findPrimesOptimized($N);
    $end = microtime(true);

    $executionTime = $end - $start;
    $optimizedTimes[] = $executionTime;

    echo "Итерация " . ($i + 1) . ": " . number_format($executionTime, 4) . " сек.\n";
}

$averageNaive = array_sum($naiveTimes) / count($naiveTimes);
$averageOptimized = array_sum($optimizedTimes) / count($optimizedTimes);

$speedup = $averageNaive / $averageOptimized;

echo "\n" . str_repeat("=", 50) . "\n";
echo "РЕЗУЛЬТАТЫ БЕНЧМАРКА\n";
echo str_repeat("=", 50) . "\n";

echo "Среднее время наивного алгоритма: " . number_format($averageNaive, 4) . " сек.\n";
echo "Среднее время оптимизированного алгоритма: " . number_format($averageOptimized, 4) . " сек.\n";
echo "Коэффициент ускорения: " . number_format($speedup, 2) . "x\n\n";

echo "ВЫВОД:\n";
echo "Оптимизированный алгоритм (проверка до √n) работает в " . number_format($speedup, 2) .
    " раз быстрее наивного подхода.\n";
echo "Это демонстрирует критическую важность выбора эффективного алгоритма\n";
echo "для задач с высокой вычислительной сложностью.\n\n";

echo "Влияние на веб‑приложения:\n";
echo "- Снижение времени отклика страницы\n";
echo "- Уменьшение нагрузки на сервер\n";
echo "- Возможность обработки больших объёмов данных\n";
echo "- Улучшение пользовательского опыта\n";
echo "- Экономия ресурсов хостинга\n";