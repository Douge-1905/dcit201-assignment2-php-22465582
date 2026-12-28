<?php
// Name: Opoku Sampene Douglas | Student ID: 22465582 | Question 1: Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Prints a test, its result, and PASS if the result is what we expected.
function check(string $description, bool $result, bool $expected): void
{
    $status = $result === $expected ? 'PASS' : 'FAIL';
    echo "[$status] $description -> " . ($result ? 'true' : 'false') . PHP_EOL;
}

$record = new StudentRecord('10234567', '  Ama Mensah  ');
echo "Created record for '{$record->getName()}' (ID {$record->studentId})" . PHP_EOL . PHP_EOL;

echo '--- Adding scores ---' . PHP_EOL;
check('Add DCIT 201 = 85', $record->addScore('DCIT 201', 85), true);
check('Add DCIT 203 = 72.5', $record->addScore('DCIT 203', 72.5), true);
check('Add MATH 121 = 58', $record->addScore('MATH 121', 58), true);
check('Add STAT 111 = 40', $record->addScore('STAT 111', 40), true);
check('Add DCIT 205 = 105 (above 100)', $record->addScore('DCIT 205', 105), false);
check('Add DCIT 205 = -5 (below 0)', $record->addScore('DCIT 205', -5), false);
check('Add DCIT 201 = 90 (duplicate course)', $record->addScore('DCIT 201', 90), false);
check("Add 'dcit201' = 70 (bad format)", $record->addScore('dcit201', 70), false);
check("Add 'DCIT 20' = 70 (bad format)", $record->addScore('DCIT 20', 70), false);
echo PHP_EOL;

echo '--- Scores, average and grades ---' . PHP_EOL;
echo 'Course count: ' . $record->getCourseCount() . PHP_EOL;
echo 'Score for DCIT 203: ' . $record->getScore('DCIT 203') . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;
foreach (['DCIT 201', 'DCIT 203', 'MATH 121', 'STAT 111', 'DCIT 999'] as $course) {
    echo "Grade for $course: " . $record->getGrade($course) . PHP_EOL;
}
$empty = new StudentRecord('10000001', 'Kofi Boateng');
echo 'Average with no scores: ' . $empty->getAverage() . PHP_EOL;
echo PHP_EOL;

echo '--- Things that must fail ---' . PHP_EOL;
try {
    $record->setName('   ');
    echo '[FAIL] Empty name was accepted' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo '[PASS] Empty name rejected: ' . $e->getMessage() . PHP_EOL;
}

try {
    $scores = $record->scores;
    echo '[FAIL] $scores was read from outside' . PHP_EOL;
} catch (Error $e) {
    echo '[PASS] $scores cannot be accessed: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
    echo '[FAIL] $studentId was changed' . PHP_EOL;
} catch (Error $e) {
    echo '[PASS] $studentId cannot be changed: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('1234', 'Yaw Asante');
    echo '[FAIL] Invalid student ID was accepted' . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo '[PASS] Invalid student ID rejected: ' . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "Final: {$record->getName()} ({$record->studentId}) - average {$record->getAverage()}" . PHP_EOL;
