<?php
$day = date('2');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Конструкция match</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Конструкция match</h1>
	<?php
	echo match (true) {
		in_array($day, [1, 2, 3, 4, 5]) => 'Это рабочий день',
		in_array($day, [6, 7]) => 'Это выходной день',
		default => 'Неизвестный день',
	};
	?>
</body>
</html>
