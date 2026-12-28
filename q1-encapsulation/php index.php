//Jethro Adjei-Anim
// 22484154
//q1-encapsulation

<?php

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('10912345', '  Ama Mensah  ');

echo "ID: {$student->studentId}" . PHP_EOL;
echo "Name: {$student->getName()}" . PHP_EOL;
echo "Average with no scores: {$student->getAverage()}" . PHP_EOL;

echo PHP_EOL . "Adding scores" . PHP_EOL;

$attempts = [
    ['DCIT 201', 85],   
    ['DCIT 203', 72.5], 
    ['MATH 223', 49],   
    ['dcit 205', 60],   
    ['DCIT205', 60],    
    ['DCIT 207', 101],  
    ['DCIT 209', -1],   
    ['DCIT 201', 90],  
];

foreach ($attempts as [$code, $score]) {
    $result = $student->addScore($code, $score) ? 'added' : 'rejected';
    echo "{$code} ({$score}): {$result}" . PHP_EOL;
}

echo PHP_EOL . "Results" . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'STAT 221'] as $code) {
    $score = $student->getScore($code) ?? '-';
    echo "{$code}: score {$score}, grade {$student->getGrade($code)}" . PHP_EOL;
}

echo "Course count: {$student->getCourseCount()}" . PHP_EOL;
echo "Average: {$student->getAverage()}" . PHP_EOL;

echo PHP_EOL . "Invalid input" . PHP_EOL;

try {
    new StudentRecord('1234', 'Kofi Boateng');
} catch (InvalidArgumentException $e) {
    echo "Bad ID: {$e->getMessage()}" . PHP_EOL;
}

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Bad name: {$e->getMessage()}" . PHP_EOL;
}

try {
    /** @disregard */
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}" . PHP_EOL;
}

try {
    /** @disregard */
    echo count($student->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}" . PHP_EOL;
}