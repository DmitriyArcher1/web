<?php

$bmw = [
	'model' => 'X5',
	'speed, km/h' => 120,
	'door' => 5,
	'year' => '2006',
];

$toyota = [
	'model' => 'Carina',
	'speed, km/h' => 130,
	'door' => 4,
	'year' => '2007',
];

$opel = [
	'model' => 'Corsa',
	'speed, km/h' => 140,
	'door' => 5,
	'year' => '2007',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Массивы</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Массивы</h1>
	<?php

	echo "bmw - {$bmw['model']} - {$bmw['speed, km/h']} - {$bmw['door']} - {$bmw['year']}<br>";
	echo "toyota - {$toyota['model']} - {$toyota['speed, km/h']} - {$toyota['door']} - {$toyota['year']}<br>";
	echo "opel - {$opel['model']} - {$opel['speed, km/h']} - {$opel['door']} - {$opel['year']}<br>";
	?>
</body>
</html>
