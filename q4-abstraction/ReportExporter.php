// Jethro Adjei-Anim
// 22484154
// q4 - Abstraction

<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable{

    use Timestampable;

    public function __construct(protected string $title,protected string $date){

    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string{
        return "Total records: {$count}. {$this->stamp($this->date)}";
    }

    final public function export(array $rows): string{
        $columns = $rows === [] ? [] : array_keys(reset($rows));
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }

    
}