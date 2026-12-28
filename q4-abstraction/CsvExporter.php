// Jethro Adjei-Anim
// 22484154
// q4 - Abstraction

<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string{
        return implode(',', array_map($this->escape(...), $row));
    }

    public function getFileExtension(): string{
        return 'csv';
    }

    
    private function escape(mixed $value): string{
        $value = (string) $value;

        if (strpbrk($value, ",\"\r\n") === false) {
            return $value;
        }

        return '"' . str_replace('"', '""', $value) . '"';
    }


}