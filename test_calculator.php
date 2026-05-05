<?php

require_once 'calculator.php';

function runTest($name, $callback)
{
    try {
        $callback();
        echo "Тест '{$name}' пройден.\n";
    } catch (Exception $e) {
        echo "Тест '{$name}' провален: " . $e->getMessage() . "\n";
    }
}

runTest('Скидка 10%', function() {
    $result = calculateDiscount(1000, 10);
    if ($result !== 900) throw new Exception("Неверный результат: ожидается 900, получено {$result}");
});

runTest('Скидка 0%', function() {
    $result = calculateDiscount(500, 0);
    if ($result !== 500) throw new Exception("Неверный результат: ожидается 500, получено {$result}");
});

runTest('Скидка 100%', function() {
    $result = calculateDiscount(800, 100);
    if ($result !== 0) throw new Exception("Неверный результат: ожидается 0, получено {$result}");
});

runTest('Отрицательный процент скидки', function() {
    try {
        calculateDiscount(1000, -10);
        throw new Exception("Исключение не было выброшено");
    } catch (InvalidArgumentException $e) {

    } catch (Exception $e) {
        throw new Exception("Выброшено неверное исключение: " . $e->getMessage());
    }
});

runTest('Процент скидки больше 100%', function() {
    try {
        calculateDiscount(1000, 110);
        throw new Exception("Исключение не было выброшено");
    } catch (InvalidArgumentException $e) {

    } catch (Exception $e) {
        throw new Exception("Выброшено неверное исключение: " . $e->getMessage());
    }
});

runTest('Отрицательная цена', function() {
    try {
        calculateDiscount(-500, 20);
        throw new Exception("Исключение не было выброшено");
    } catch (InvalidArgumentException $e) {

    } catch (Exception $e) {
        throw new Exception("Выброшено неверное исключение: " . $e->getMessage());
    }
});

runTest('Нечисловые данные', function() {
    try {
        calculateDiscount('500', 10);
        throw new Exception("Исключение не было выброшено");
    } catch (InvalidArgumentException $e) {

    } catch (Exception $e) {
        throw new Exception("Выброшено неверное исключение: " . $e->getMessage());
    }
});
?>