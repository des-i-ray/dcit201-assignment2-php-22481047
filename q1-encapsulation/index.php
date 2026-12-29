<?php
// Name: Acheampong Desiree Kurang
// Student ID: 22481047
// Question: 1 - Encapsulation

declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

function show(string $label, mixed $value): void
{
    if (is_bool($value)) {
        $value = $value ? 'true (accepted)' : 'false (rejected)';
    } elseif (is_float($value)) {
        $value = number_format($value, 2);
    }
    echo str_pad($label, 48) . ' -> ' . $value . PHP_EOL;
}

$record = new StudentRecord('10987654', '  Ama Mensah  ');
echo "Record for: " . $record->getName() . " (ID " . $record->studentId . ")" . PHP_EOL . PHP_EOL;

echo "Adding scores" . PHP_EOL;
show('addScore("DCIT 201", 85)',      $record->addScore('DCIT 201', 85));
show('addScore("DCIT 205", 72.5)',    $record->addScore('DCIT 205', 72.5));
show('addScore("MATH 223", 58)',      $record->addScore('MATH 223', 58));
show('addScore("UGRC 210", 40)',      $record->addScore('UGRC 210', 40));
show('addScore("DCIT 207", 79.5)',    $record->addScore('DCIT 207', 79.5));

echo PHP_EOL . "Rejected" . PHP_EOL;
show('addScore("DCIT 301", 101)  above 100',  $record->addScore('DCIT 301', 101));
show('addScore("DCIT 301", -1)   below 0',    $record->addScore('DCIT 301', -1));
show('addScore("DCIT 201", 90)   duplicate',  $record->addScore('DCIT 201', 90));
show('addScore("dcit 301", 70)   bad format', $record->addScore('dcit 301', 70));
show('addScore("DCIT301", 70)    bad format', $record->addScore('DCIT301', 70));

echo PHP_EOL . "Average and grades" . PHP_EOL;
show('Courses', $record->getCourseCount());
show('Average', $record->getAverage());
foreach (['DCIT 201', 'DCIT 207', 'DCIT 205', 'MATH 223', 'UGRC 210', 'CSEN 999'] as $code) {
    $score = $record->getScore($code);
    show("getGrade(\"$code\")" . ($score === null ? '' : " [$score]"), $record->getGrade($code));
}
show('Average of an empty record', (new StudentRecord('11112222', 'Kofi Boateng'))->getAverage());

echo PHP_EOL . "try/catch checks" . PHP_EOL;

try {
    $record->setName('   ');
    echo "Empty name accepted (this should not happen)" . PHP_EOL;
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}
$record->setName('  Ama A. Mensah ');
echo "Name after setName with spaces: \"" . $record->getName() . "\"" . PHP_EOL;

try {
    new StudentRecord('1234', 'Yaw Asare');
} catch (InvalidArgumentException $e) {
    echo "Bad student ID rejected: " . $e->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Reading \$scores from outside failed: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->scores = ['DCIT 201' => 100.0];
} catch (Error $e) {
    echo "Writing \$scores from outside failed: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo "Changing \$studentId failed: " . $e->getMessage() . PHP_EOL;
}
echo "studentId is still " . $record->studentId . PHP_EOL;