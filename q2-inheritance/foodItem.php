<?php
declare(strict_types=1);

/*
* Name: Samuel osei
 * Student ID: 22467897
 * Question 2: Inheritance (Campus Shop Products)
 */
require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $expiryDate)) {
            throw new InvalidArgumentException('Expiry date must look like 2026-12-31 (Y-m-d).');
        }
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}
