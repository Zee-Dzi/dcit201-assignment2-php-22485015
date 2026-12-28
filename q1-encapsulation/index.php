<?php
declare(strict_types=1);

// Zelda Dzifa Sefordzi
// 22485015
// Question 1

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('22425510', '  John Mensah  ');
echo "Student: {$record->getName()} ({$record->studentId})\n";
echo "Average with no scores: {$record->getAverage()}\n";

$tests = [
    ['DCIT 201', 85],
    ['STAT 221', 70],
    ['MATH 223', 65],
    ['DCIT 203', 105], 
    ['DCIT 201', 50],  
    ['dcit201', 60],    
];

foreach ($tests as [$code, $score]) {
    $result = $record->addScore($code, $score) ? 'added' : 'rejected';
    echo "$code ($score): $result\n";
}

echo "Courses: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";

foreach (['DCIT 201', 'STAT 221', 'MATH 223', 'CBAS 210'] as $code) {
    echo "$code grade: {$record->getGrade($code)}\n";
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}

try {
    $record->studentId = '87654321';
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}