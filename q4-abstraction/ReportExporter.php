<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each format must decide how a header and a row look.
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    // Shared by every format (a subclass may still extend it).
    protected function formatFooter(int $count): string
    {
        return "Records: $count | " . $this->stamp($this->date);
    }

    // The fixed steps, the same for every format: header, rows, footer.
    // final, so no subclass can change the order of the steps.
    final public function export(array $rows): string
    {
        $firstRow = $rows === [] ? [] : $rows[array_key_first($rows)];
        $columns = array_keys($firstRow);

        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines) . PHP_EOL;
    }
}
