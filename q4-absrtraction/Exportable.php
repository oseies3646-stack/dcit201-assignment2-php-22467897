<?php
declare(strict_types=1);

/*
 * Name: Samuel osei
 * Student ID: 22467897
 * Question 4: Abstraction (Report Exporters)
 */
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
