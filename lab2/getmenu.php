<?php declare(strict_types=1);


/**
 * Отрисовывает навигационное меню.
 *
 * @param array $menu     Массив элементов меню с ключами 'link' и 'href'
 * @param bool  $vertical Ориентация меню: true — вертикальное, false — горизонтальное
 *
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void
{
	$class = $vertical ? 'menu' : 'menu horizontal';
	?>
	<ul class="<?= $class ?>">
		<?php foreach ($menu as $item): ?>
			<li><a href='<?= $item['href'] ?>'><?= $item['link'] ?></a></li>
		<?php endforeach; ?>
	</ul>
	<?php
}


$leftMenu = [
	['link' => 'Домой', 'href' => 'index.php'],
	['link' => 'О нас', 'href' => 'about.php'],
	['link' => 'Контакты', 'href' => 'contact.php'],
	['link' => 'Таблица умножения', 'href' => 'table.php'],
	['link' => 'Калькулятор', 'href' => 'calc.php'],
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Меню</title>
	<style>
		/* .menu {
			list-style-type: none;
			margin: 0;
			padding: 0;
		}

		.horizontal li {
			display: inline;
			padding: 5px;
		} */
	</style>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Меню</h1>
	<?php
	echo '<h2>Вертикальное меню</h2>';
	getMenu($leftMenu);

	echo '<h2>Горизонтальное меню</h2>';
	getMenu($leftMenu, false);
	?>
</body>
</html>
