<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(private string $cardNumber)
    {
        if (strlen($cardNumber) < 13 || strlen($cardNumber) > 19 || !ctype_digit($cardNumber)) {
            throw new InvalidArgumentException('Card number must be 13 to 19 digits.');
        }
    }

    // only the last 4 digits are shown
    public function getName(): string
    {
        return 'Card (**** ' . substr($this->cardNumber, -4) . ')';
    }

    // 2.5% of the amount
    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}
