<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * mpus Shop Products)
 */
require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb,
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' - Storage: ' . $this->storageGb . 'GB';
    }

    public function getShortName(): string
    {
        return $this->name . ' ' . $this->storageGb . 'GB';
    }
}
