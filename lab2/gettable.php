<?php declare(strict_types=1);

/**
 * Отрисовывает таблицу умножения в виде HTML-таблицы.
 *
 * @param int $cols  Количество столбцов (по умолчанию 5)
 * @param int $rows  Количество строк (по умолчанию 5)
 * @param string $color  Цвет фона заголовков (по умолчанию 'yellow')
 *
 * @return int Количество вызовов функции
 */
function getTable(int $cols = 5, int $rows = 5, string $color = 'yellow'): int
{
	static $count = 0;
	$count++;
	?>
	<table>
		<?php for ($row = 0; $row <= $rows; $row++): ?>
			<tr>
				<?php for ($col = 0; $col <= $cols; $col++): ?>
					<?php if ($row === 0 || $col === 0): ?>
						<th style="background-color: <?= $color ?>;"><?= $row === 0 ? ($col === 0 ? '' : $col) : $row ?></th>
					<?php else: ?>
						<td><?= $row * $col ?></td>
					<?php endif; ?>
				<?php endfor; ?>
			</tr>
		<?php endfor; ?>
	</table>
	<?php
	return $count;
}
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
	</style>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Таблица умножения</h1>
	<?php

	getTable(3, 3, 'lightblue');
	echo '<br>';

	getTable(7, 4, 'lightgreen');
	echo '<br>';

	getTable();
	echo '<br>';

	getTable(4);
	echo '<br>';

	getTable(6, 6);
	echo '<br>';

	echo '<p>Общее число вызовов функции getTable(): ' . getTable() . '</p>';
	?>
</body>
</html>
