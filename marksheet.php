<?php
$marks = [
    "Internet Technology" => 85,
    "Java" => 78,
    "Database" => 92,
    "Java Programming" => 88
];

$total = array_sum($marks);
$average = $total / count($marks);
$percentage = $average;

if ($percentage >= 80) $grade = "A";
elseif ($percentage >= 60) $grade = "B";
elseif ($percentage >= 40) $grade = "C";
else $grade = "F";

echo "<b>MARK SHEET</b><br><br>";
foreach ($marks as $subject => $mark) {
    echo "$subject: $mark<br>";
}
echo "----------------------<br>";
echo "Total Marks: $total<br>";
echo "Average: " . round($average, 2) . "<br>";
echo "Percentage: " . round($percentage, 2) . "%<br>";
echo "Grade: $grade<br>";
?>
