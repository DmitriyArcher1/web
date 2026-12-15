<?php
declare(strict_types=1);

/**
 * Выводит меню с указанной ориентацией.
 * @param array<array{link: string, href: string}> $menu Пункты меню.
 * @param bool $vertical Вертикальное меню, если true.
 */
function getMenu(array $menu, bool $vertical = true): void
{
	echo '<ul class="menu' . ($vertical ? '' : ' horizontal') . '">';
	foreach ($menu as $item) {
		$href = htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8');
		$link = htmlspecialchars($item['link'], ENT_QUOTES, 'UTF-8');
		echo "<li><a href=\"$href\">$link</a></li>";
	}
	echo '</ul>';
}

/**
 * Выводит таблицу умножения и возвращает число вызовов функции.
 * @param int $cols Количество столбцов.
 * @param int $rows Количество строк.
 * @param string $color Цвет первой строки и первого столбца.
 * @return int Число вызовов.
 */
function getTable(int $cols = 5, int $rows = 5, string $color = 'yellow'): int
{
	static $count = 0;
	$count++;
	$color = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');
	echo '<table>';
	for ($row = 1; $row <= $rows; $row++) {
		echo '<tr>';
		for ($col = 1; $col <= $cols; $col++) {
			$value = $row * $col;
			if ($row === 1 || $col === 1) {
				echo "<th style=\"background-color: $color;\">$value</th>";
			} else {
				echo "<td>$value</td>";
			}
		}
		echo '</tr>';
	}
	echo '</table>';
	return $count;
}
