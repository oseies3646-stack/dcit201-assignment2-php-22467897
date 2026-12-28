<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 4: Abstraction (Report Exporters)
 */
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
