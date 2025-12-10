<?php
$num1 = 15;
$num2 = 8;
$sum = $num1 + $num2;

echo "Первое число: $num1<br>";
echo "Второе число: $num2<br>";
echo "Сумма чисел: $num1 + $num2 = $sum<br><br>";

if ($sum % 2 == 0) {
    echo "Сумма $sum является четным числом.";
} else {
    echo "Сумма $sum является нечетным числом.";
}
?>