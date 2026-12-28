<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    // no fee for cash
    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
