<?php
$news = [
    ["title" => "Открылась новая библиотека", "views" => 120],
    ["title" => "Итоги олимпиады по программированию", "views" => 340],
    ["title" => "Расписание сессии обновлено", "views" => 980],
    ["title" => "Встреча выпускников факультета", "views" => 75],
    ["title" => "Стартовал набор в спортивные секции", "views" => 210],
];

$popularCount = 0;
foreach ($news as $item) {
    if ($item["views"] > 200) {
        echo $item["title"] . " — " . $item["views"] . " просмотров — популярная новость!<br>";
        $popularCount++;
    }
}

echo "<br>Всего популярных новостей: " . $popularCount;
