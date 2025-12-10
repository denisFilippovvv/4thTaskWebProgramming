<?php

$users = [
    [
        "name" => "Алексей Анисимов",
        "age" => 25,
        "city" => "Йошкар-Ола"
    ],
    [
        "name" => "Дмитрий Елисеев",
        "age" => 32,
        "city" => "Санкт-Петербург"
    ],
    [
        "name" => "Денис Филиппов",
        "age" => 28,
        "city" => "Казань"
    ],
    [
        "name" => "Даниил Гаврилов",
        "age" => 45,
        "city" => "Новосибирск"
    ]
];

echo "<h2>Информация о пользователях:</h2>";

echo "<ul>";
foreach ($users as $user) {
    echo "<li>";
    echo "<strong>Имя:</strong> " . $user["name"] . "<br>";
    echo "<strong>Возраст:</strong> " . $user["age"] . " лет<br>";
    echo "<strong>Город:</strong> " . $user["city"];
    echo "</li>";
}
echo "</ul>";
?>