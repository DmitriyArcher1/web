<?php declare(strict_types=1);

$cols = 3;
$rows = 6;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Таблица умножения</title>
	<style>
		table {
			border: 2px solid black;
			border-collapse: collapse;
		}

		th,
		td {
			padding: 10px;
			border: 1px solid black;
		}

		th {
			background-color: yellow;
		}
	</style>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Таблица умножения</h1>
	<?php
	?>
	<table>
		<?php for ($row = 0; $row <= $rows; $row++): ?>
			<tr>
				<?php for ($col = 0; $col <= $cols; $col++): ?>
					<?php if ($row === 0 || $col === 0): ?>
						<th><?= $row === 0 ? ($col === 0 ? '' : $col) : $row ?></th>
					<?php else: ?>
						<td><?= $row * $col ?></td>
					<?php endif; ?>
				<?php endfor; ?>
			</tr>
		<?php endfor; ?>
	</table>
</body>
</html>
