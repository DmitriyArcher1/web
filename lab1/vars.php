<?php

$name = 'Дмитрий';
$age = 19;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Переменные и вывод</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Переменные и вывод</h1>
	<?php

	// Вывод фраз с новой строки
	echo "Меня зовут: $name<br>";
	echo "Мне $age лет<br>";

	// Вывод типов переменных
	echo "Тип переменной \$name: " . gettype($name) . "<br>";
	echo "Тип переменной \$age: " . gettype($age) . "<br>";

	// Удаление переменных
	unset($name, $age);
	?>
</body>
</html>
