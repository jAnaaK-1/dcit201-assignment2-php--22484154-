<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string{

    $folder = __DIR__ . '/output';

    if (!is_dir($folder)){
        mkdir($folder);
    }

    $file = "{$basename}.{$e->getFileExtension()}";
    file_put_contents("{$folder}/{$file}", $e->export($rows));

    return "output/{$file}";
    
}