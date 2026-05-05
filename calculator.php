<?php

function calculateDiscount(float $price, float $percent): float
{
    if ($price < 0) {
        throw new InvalidArgumentException("Цена не может быть отрицательной.");
    }
    if ($percent < 0) {
        throw new InvalidArgumentException("Скидка не может быть отрицательной.");
    }
    if ($percent > 100) {
        throw new InvalidArgumentException("Скидка не может превышать 100%.");
    }

    return $price * (1 - $percent / 100);
}
?>