<?php

define('CONSTANT', 'Привет, мир!');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Константы</h1>
	<?php

	// Проверка существования и вывод константы
	if (defined('CONSTANT')) {
		echo 'Константа CONSTANT существует. Значение: ' . CONSTANT . '<br>';
	} else {
		echo 'Константа CONSTANT не существует.<br>';
	}

	// Версия PHP
	echo 'Версия PHP: ' . PHP_VERSION . '<br>';

	// Директория скрипта (магическая константа)
	echo 'Директория скрипта: ' . __DIR__ . '<br>';
	?>
</body>
</html>
