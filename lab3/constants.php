<?php
declare(strict_types=1);

$constants = get_defined_constants(true);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Константы PHP</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Все определённые константы PHP</h1>
	<?php foreach ($constants as $group => $items): ?>
		<h2><?= htmlspecialchars($group, ENT_QUOTES, 'UTF-8') ?></h2>
		<dl>
			<?php foreach ($items as $name => $value): ?>
				<dt><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></dt>
				<dd><pre><?= htmlspecialchars(var_export($value, true), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></pre></dd>
			<?php endforeach; ?>
		</dl>
	<?php endforeach; ?>
</body>
</html>
