<?php declare(strict_types=1);

/*
 * Анонимная функция $swap, которая меняет местами аргументы, переданные по ссылке.
 */

$swap = function (mixed &$a, mixed &$b): void {
	$temp = $a;
	$a = $b;
	$b = $temp;
};

$a = 5;
$b = 8;
$swap($a, $b);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функция swap</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Функция swap</h1>
	<?php
	// Демонстрация работы
	echo "После обмена:<br>";
	echo "a = $a (ожидалось 8)<br>";
	echo "b = $b (ожидалось 5)<br>";

	echo "<br>Проверка:<br>";
	echo '5 === $b: ' . (5 === $b ? 'true' : 'false') . '<br>';
	echo '8 === $a: ' . (8 === $a ? 'true' : 'false') . '<br>';
	?>
</body>
</html>
