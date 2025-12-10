<?php
$result = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = (float)$_POST['num1'];
    $num2 = (float)$_POST['num2'];
    $op = $_POST['operation'];
    
    switch ($op) {
        case 'add':
            $result = $num1 + $num2;
            break;
        case 'subtract':
            $result = $num1 - $num2;
            break;
        case 'multiply':
            $result = $num1 * $num2;
            break;
        case 'divide':
            if ($num2 != 0) {
                $result = $num1 / $num2;
            } else {
                $result = 'Ошибка: деление на ноль';
            }
            break;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Калькулятор</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Калькулятор</h2>
    
    <form method="post">
        <input type="number" name="num1" placeholder="Число 1" required>
        <select name="operation">
            <option value="add">+</option>
            <option value="subtract">-</option>
            <option value="multiply">*</option>
            <option value="divide">/</option>
        </select>
        <input type="number" name="num2" placeholder="Число 2" required>
        <button type="submit">=</button>
    </form>
    
    <?php if ($result !== ''): ?>
        <div class="result">
            <strong>Результат:</strong> <?= $result ?>
        </div>
    <?php endif; ?>
</body>
</html>