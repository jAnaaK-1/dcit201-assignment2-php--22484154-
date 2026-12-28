// Jethro Adjei-Anim
// 22484154
// q4 - Abstraction

<?php

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string{

        return "Generated on {$date}";

    
    }
}