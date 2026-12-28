<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

// The contract: anything Exportable can turn rows into text and name its file type.
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
