<?php
$grades = [5, 4, 3, 5, 4];

function getGradeLabel(int $grade): string
{
    return match ($grade) {
        5 => "Отлично",
        4 => "Хорошо",
        3 => "Удовлетворительно",
        2 => "Неудовлетворительно",
        default => "Неизвестная оценка",
    };
}

foreach ($grades as $grade) {
    echo $grade . " — " . getGradeLabel($grade) . "<br>";
}