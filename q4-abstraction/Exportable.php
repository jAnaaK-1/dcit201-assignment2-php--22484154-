// Jethro Adjei-Anim
// 22484154
// q4 - abstraction

<?php

declare(strict_types=1);

interface Exportable{
    public function export(array $rows): string;
    
    public function getFileExtension(): string;

}
