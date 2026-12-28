<?php
declare(strict_types=1);

/*
* Name: Samuel osei
 * Student ID: 22467897
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        if (strlen($phone) !== 10 || !ctype_digit($phone) || $phone[0] !== '0') {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ', ' . $this->phone . ')';
    }

    // 1% of the amount
    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
