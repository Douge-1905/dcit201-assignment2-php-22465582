<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

// A trait: reusable code that is copied into any class that uses it.
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
