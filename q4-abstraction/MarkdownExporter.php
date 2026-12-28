<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    // Title as a heading, then the table's header row and divider row.
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}" . PHP_EOL . PHP_EOL . $header . PHP_EOL . $divider;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(fn($value) => (string) $value, array_values($row));
        return '| ' . implode(' | ', $cells) . ' |';
    }

    // A blank line ends the Markdown table, then the shared footer in italics.
    protected function formatFooter(int $count): string
    {
        return PHP_EOL . '_' . parent::formatFooter($count) . '_';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
