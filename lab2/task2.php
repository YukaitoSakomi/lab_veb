<?php
$grades = [5, 4, 3, 5, 4];

foreach ($grades as $grade) {
    echo $grade . "<br>";
}

$average = round(array_sum($grades) / count($grades), 2);
echo "<br>Средний балл: " . $average;