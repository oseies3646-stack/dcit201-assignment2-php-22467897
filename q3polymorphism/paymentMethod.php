<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 3: Polymorphism (Checkout Payment Methods)
 */
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
