<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->joinValues($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->joinValues(array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // Separates values with commas. A value that contains a comma or a quote
    // is wrapped in quotes (and its quotes doubled) so the CSV stays valid.
    private function joinValues(array $values): string
    {
        $cells = [];
        foreach ($values as $value) {
            $text = (string) $value;
            if (str_contains($text, ',') || str_contains($text, '"')) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            $cells[] = $text;
        }
        return implode(',', $cells);
    }
}
