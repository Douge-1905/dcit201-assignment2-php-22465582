<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

// Depends only on the Exportable interface, not on CSV or Markdown.
function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $path, $e->export($rows));

    return $path;
}
