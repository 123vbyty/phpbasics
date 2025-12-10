<?php
// Задание 1: Работа с переменными и типами данных
echo "<h2>Задание 1: Переменные и типы данных</h2>";

// 1.1 Объявите переменные разных типов
$integerVar = 42;
$floatVar = 3.14;
$stringVar = "Hello, PHP!";
$boolVar = true;
$arrayVar = [1, 2, 3, 4, 5];
$nullVar = null;

// 1.2 Выведите типы переменных
echo "Тип \$integerVar: " . gettype($integerVar) . "<br>";
echo "Тип \$floatVar: " . gettype($floatVar) . "<br>";
echo "Тип \$stringVar: " . gettype($stringVar) . "<br>";
echo "Тип \$boolVar: " . gettype($boolVar) . "<br>";
echo "Тип \$arrayVar: " . gettype($arrayVar) . "<br>";
echo "Тип \$nullVar: " . gettype($nullVar) . "<br>";

// 1.3 Преобразование типов
echo "<h3>Преобразование типов:</h3>";
$numString = "123";
$convertedInt = (int)$numString;
echo "Строка '$numString' преобразована в integer: $convertedInt<br>";

$intNumber = 456;
$convertedString = (string)$intNumber;
echo "Число $intNumber преобразовано в строку: '$convertedString'<br>";
?>
<?php
// Задание 2: Константы и суперглобальные переменные
echo "<h2>Задание 2: Константы и суперглобальные</h2>";

// 2.1 Определение констант
define("SITE_NAME", "My PHP Site");
const PI = 3.14159;
const MAX_USERS = 100;

echo "Название сайта: " . SITE_NAME . "<br>";
echo "Значение PI: " . PI . "<br>";
echo "Максимум пользователей: " . MAX_USERS . "<br>";

// 2.2 Работа с суперглобальными переменными
echo "<h3>Информация о сервере:</h3>";
echo "Имя сервера: " . $_SERVER['SERVER_NAME'] . "<br>";
echo "Порт сервера: " . $_SERVER['SERVER_PORT'] . "<br>";
echo "Текущий файл: " . $_SERVER['PHP_SELF'] . "<br>";

// 2.3 Работа с GET параметрами (если есть)
if (!empty($_GET)) {
    echo "<h3>GET параметры:</h3>";
    foreach ($_GET as $key => $value) {
        echo "$key = $value<br>";
    }
}

// 2.4 Работа с POST данными (для формы)
echo "<h3>Пример формы для POST данных:</h3>";
?>
<form method="POST" action="">
    <input type="text" name="username" placeholder="Введите имя">
    <input type="submit" value="Отправить">
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['username'])) {
    echo "Привет, " . htmlspecialchars($_POST['username']) . "!<br>";
}
?>
<?php
// Задание 3: Операторы
echo "<h2>Задание 3: Операторы</h2>";

// 3.1 Арифметические операторы
$a = 15;
$b = 4;
echo "Арифметические операторы:<br>";
echo "$a + $b = " . ($a + $b) . "<br>";
echo "$a - $b = " . ($a - $b) . "<br>";
echo "$a * $b = " . ($a * $b) . "<br>";
echo "$a / $b = " . ($a / $b) . "<br>";
echo "$a % $b = " . ($a % $b) . "<br>";
echo "$a ** $b = " . ($a ** $b) . "<br>";

// 3.2 Операторы сравнения
echo "<h3>Операторы сравнения:</h3>";
echo "$a == $b: " . (int)($a == $b) . "<br>";
echo "$a != $b: " . (int)($a != $b) . "<br>";
echo "$a > $b: " . (int)($a > $b) . "<br>";
echo "$a < $b: " . (int)($a < $b) . "<br>";
echo "$a >= $b: " . (int)($a >= $b) . "<br>";
echo "$a <= $b: " . (int)($a <= $b) . "<br>";

// 3.3 Логические операторы
$x = true;
$y = false;
echo "<h3>Логические операторы:</h3>";
echo "\$x && \$y: " . (int)($x && $y) . "<br>";
echo "\$x || \$y: " . (int)($x || $y) . "<br>";
echo "!\$x: " . (int)(!$x) . "<br>";

// 3.4 Тернарный оператор
$age = 20;
$status = ($age >= 18) ? "совершеннолетний" : "несовершеннолетний";
echo "Возраст $age лет: $status<br>";
?>
<?php
// Задание 4: Управляющие конструкции
echo "<h2>Задание 4: Управляющие конструкции</h2>";

// 4.1 Условные операторы
$score = 85;
echo "Оценка: $score<br>";

if ($score >= 90) {
    echo "Отлично!<br>";
} elseif ($score >= 75) {
    echo "Хорошо!<br>";
} elseif ($score >= 60) {
    echo "Удовлетворительно<br>";
} else {
    echo "Неудовлетворительно<br>";
}

// 4.2 Switch-case
$day = date("N"); // 1-7 (понедельник-воскресенье)
echo "<h3>День недели (switch):</h3>";

switch ($day) {
    case 1:
        echo "Понедельник<br>";
        break;
    case 2:
        echo "Вторник<br>";
        break;
    case 3:
        echo "Среда<br>";
        break;
    case 4:
        echo "Четверг<br>";
        break;
    case 5:
        echo "Пятница!<br>";
        break;
    case 6:
    case 7:
        echo "Выходной день!<br>";
        break;
    default:
        echo "Неизвестный день<br>";
}

// 4.3 Циклы
echo "<h3>Циклы:</h3>";

// Цикл for
echo "Числа от 1 до 5 (for): ";
for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}
echo "<br>";

// Цикл while
echo "Четные числа до 10 (while): ";
$j = 0;
while ($j <= 10) {
    if ($j % 2 == 0 && $j > 0) {
        echo $j . " ";
    }
    $j++;
}
echo "<br>";

// Цикл do-while
echo "Обратный счет 3-1 (do-while): ";
$k = 3;
do {
    echo $k . " ";
    $k--;
} while ($k > 0);
echo "<br>";

// Цикл foreach с массивом
$colors = ["red", "green", "blue", "yellow"];
echo "Цвета (foreach): ";
foreach ($colors as $color) {
    echo $color . " ";
}
echo "<br>";

// 4.4 Альтернативный синтаксис для управляющих структур
echo "<h3>Альтернативный синтаксис:</h3>";
$isAdmin = true;
?>

<?php if ($isAdmin): ?>
    <p style="color: green;">Вы администратор системы</p>
<?php else: ?>
    <p style="color: blue;">Вы обычный пользователь</p>
<?php endif; ?>

<?php
// 4.5 Конструкции break и continue
echo "<h3>Break и continue:</h3>";
echo "Числа от 1 до 10, пропуская 5 и останавливаясь на 8: ";
for ($i = 1; $i <= 10; $i++) {
    if ($i == 5) {
        continue; // пропускаем 5
    }
    if ($i == 9) {
        break; // останавливаемся перед 9
    }
    echo $i . " ";
}
?>
<?php
// Задание 5: Практическая задача - калькулятор
echo "<h2>Задание 5: Простой калькулятор</h2>";

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = (float)$_POST['num1'];
    $num2 = (float)$_POST['num2'];
    $operation = $_POST['operation'];
    $result = 0;
    $error = "";
    
    switch ($operation) {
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
                $error = "Ошибка: деление на ноль!";
            }
            break;
        default:
            $error = "Неизвестная операция";
    }
}
?>

<form method="POST" action="">
    <label>Первое число: 
        <input type="number" name="num1" step="any" required value="<?php echo $_POST['num1'] ?? ''; ?>">
    </label><br><br>
    
    <label>Второе число: 
        <input type="number" name="num2" step="any" required value="<?php echo $_POST['num2'] ?? ''; ?>">
    </label><br><br>
    
    <label>Операция:
        <select name="operation">
            <option value="add" <?php echo (($_POST['operation'] ?? '') == 'add') ? 'selected' : ''; ?>>Сложение (+)</option>
            <option value="subtract" <?php echo (($_POST['operation'] ?? '') == 'subtract') ? 'selected' : ''; ?>>Вычитание (-)</option>
            <option value="multiply" <?php echo (($_POST['operation'] ?? '') == 'multiply') ? 'selected' : ''; ?>>Умножение (×)</option>
            <option value="divide" <?php echo (($_POST['operation'] ?? '') == 'divide') ? 'selected' : ''; ?>>Деление (÷)</option>
        </select>
    </label><br><br>
    
    <input type="submit" value="Вычислить">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($result)) {
    echo "<h3>Результат:</h3>";
    if (!empty($error)) {
        echo "<p style='color: red;'>$error</p>";
    } else {
        echo "<p>{$num1} ";
        switch ($operation) {
            case 'add': echo "+"; break;
            case 'subtract': echo "-"; break;
            case 'multiply': echo "×"; break;
            case 'divide': echo "÷"; break;
        }
        echo " {$num2} = <strong>{$result}</strong></p>";
    }
}
?>