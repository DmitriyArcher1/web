<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Цикл while</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Цикл while</h1>
	<?php

	$i = 1;
	while ($i <= 50) {
		if ($i % 2 !== 0) {
			echo $i . '<br>';
		}
		$i++;
	}
	?>
</body>
</html>
