<?php
$news = [
    ["title" => "Открылась новая библиотека", "views" => 120],
    ["title" => "Итоги олимпиады по программированию", "views" => 340],
    ["title" => "Расписание сессии обновлено", "views" => 980],
    ["title" => "Встреча выпускников факультета", "views" => 75],
    ["title" => "Стартовал набор в спортивные секции", "views" => 210],
];

$totalViews = 0;
foreach ($news as $item) {
    $totalViews += $item["views"];
}

$averageViews = round($totalViews / count($news), 1);

echo "Суммарное число просмотров: " . $totalViews . "<br>";
echo "Среднее число просмотров на одну новость: " . $averageViews;
