// Jethro Adjei-Anim
// 22484154

<?php

declare(strict_types=1);
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}