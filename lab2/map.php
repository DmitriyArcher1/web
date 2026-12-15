<?php declare(strict_types=1);

/**
 * Применяет коллбэк к каждому элементу массива и возвращает изменённый массив.
 *
 * @param array    $array    Исходный массив
 * @param callable $callback Функция-обработчик для каждого элемента
 *
 * @return array Изменённый массив
 */
function map(array $array, callable $callback): array
{
	$result = [];
	foreach ($array as $key => $value) {
		$result[$key] = $callback($value);
	}
	return $result;
}

$numbers = [1, 2, 3, 4, 5];
$squared = map($numbers, fn(int $n): int => $n ** 2);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функция map</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Функция map</h1>
	<?php
	echo "Исходный массив: [" . implode(', ', $numbers) . "]<br>";
	echo "После возведения в квадрат: [" . implode(', ', $squared) . "]<br>";
	?>
</body>
</html>
