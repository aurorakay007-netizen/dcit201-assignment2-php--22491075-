/*  NAME: Affram Kelvin Augustine Selorm
    STUDENT ID: 22491075
    QUESTION: 1
*/

<?php

require_once 'StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ' -> ' . ($result ? 'ADDED' : 'REJECTED') . PHP_EOL;
}

$record = new StudentRecord('22491075', 'Affram Kelvin Augustine Selorm');
echo "Record: {$record->studentId} - {$record->getName()}" . PHP_EOL;

show('DCIT 201, 85', $record->addScore('DCIT 201', 85));
show('DCIT 203, 72', $record->addScore('DCIT 203', 72));
show('MATH 223, 64', $record->addScore('MATH 223', 64));
show('DCIT 205, 105 (above 100)', $record->addScore('DCIT 205', 105));
show('DCIT 201, 90 (duplicate)', $record->addScore('DCIT 201', 90));
show('dcit201, 70 (bad code)', $record->addScore('dcit201', 70));

echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'DCIT 203', 'MATH 223', 'DCIT 205'] as $code) {
    echo "$code grade: {$record->getGrade($code)}" . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->scores['DCIT 201'] = 100;
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
