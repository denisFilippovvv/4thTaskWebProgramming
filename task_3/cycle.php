<?php

function printNumbers($start, $end) {
    for ($i = $start; $i <= $end; $i++) {
        echo $i . "<br>";
    }
}

echo "<h2>Вывод чисел от 1 до 10:</h2>";
printNumbers(1, 10);
?>