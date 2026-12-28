<?php
declare(strict_types=1);

/*
* Name: Samuel osei
 * Student ID: 22467897
 * Question 2: Inheritance (Campus Shop Products)
 */
require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Warranty: ' . $this->warrantyMonths . ' months';
    }
}
