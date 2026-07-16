<?php
$students = [
    ["Ahmed", 95],
    ["Mohamed", 82],
    ["Ali", 74],
    ["Sara", 61],
    ["Mona", 48]
];

$passCount = 0;
$failCount = 0;
$total = 0;
$highestName = "";
$highestScore = 0;

for ($i = 0; $i < count($students); $i++) {
    $name = $students[$i][0];
    $score = $students[$i][1];

    echo "Name: " . $name . " - Score: " . $score . "\n";

    // print grade
    if ($score > 90) {
        $grade = "A";
    } elseif ($score >= 80) {
        $grade = "B";
    } elseif ($score >= 70) {
        $grade = "C";
    } elseif ($score >= 60) {
        $grade = "D";
    } else {
        $grade = "F";
    }
    echo "Grade: " . $grade . "\n";
    echo "-----------------------\n";

    if ($score >= 60) {
        $passCount++;
    } else {
        $failCount++;
    }

    $total = $total + $score;

    if ($score > $highestScore) {
        $highestScore = $score;
        $highestName = $name;
    }
}

$average = $total / count($students);

echo "Number of students who passed: " . $passCount . "\n";
echo "Number of students who failed: " . $failCount . "\n";
echo "Average score: " . $average . "\n";
echo "Student with the highest score is: " . $highestName . " with " . $highestScore . "\n";
?>