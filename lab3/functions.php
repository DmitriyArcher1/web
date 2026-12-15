<?php
declare(strict_types=1);

$extensions = get_loaded_extensions();
$total = 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Функции модулей PHP</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Загруженные модули и их функции</h1>
	<?php foreach ($extensions as $extension): ?>
		<h2><?= htmlspecialchars($extension, ENT_QUOTES, 'UTF-8') ?></h2>
		<?php
		$functions = get_extension_funcs($extension) ?: [];
		$total += count($functions);
		?>
		<?php if ($functions === []): ?>
			<p>Модуль не предоставляет функций.</p>
		<?php else: ?>
			<ul>
				<?php foreach ($functions as $function): ?>
					<li><?= htmlspecialchars($function, ENT_QUOTES, 'UTF-8') ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	<?php endforeach; ?>
	<p>Общее количество функций: <?= $total ?></p>
</body>
</html>
