// Jethro Adjei-Anim
// 22484154
// q4 - Abstraction

<?php

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{

        $separator = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($separator);
    }

    protected function formatRow(array $row): string{

        $cells = array_map(fn (mixed $value): string => str_replace('|', '\|', (string) $value),$row);

        return '| ' . implode(' | ', $cells) . ' |';

    }


    protected function formatFooter(int $count): string{

        return "\n" . parent::formatFooter($count);

    }

    public function getFileExtension(): string{

        return 'md';

    }
    
}