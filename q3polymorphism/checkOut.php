<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
require_once __DIR__ . '/PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return 'Amount: GHS ' . number_format($amount, 2, '.', '')
        . ' | ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2, '.', '')
        . ' | Total: GHS ' . number_format($total, 2, '.', '');
}
