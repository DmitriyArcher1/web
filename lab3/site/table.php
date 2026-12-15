<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/lib.inc.php';
require __DIR__ . '/inc/data.inc.php';

$cols = filter_input(INPUT_GET, 'cols', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]) ?: $cols;
$rows = filter_input(INPUT_GET, 'rows', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]) ?: $rows;
$colorInput = filter_input(INPUT_GET, 'color');
if (is_string($colorInput) && preg_match('/^#[0-9a-fA-F]{6}$/', $colorInput)) {
	$color = $colorInput;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Таблица умножения</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <!-- Верхняя часть страницы -->
    <?php require __DIR__ . '/inc/top.inc.php'; ?>
    <!-- Верхняя часть страницы -->
  </header>
  <section>
    <!-- Заголовок -->
    <h1>Таблица умножения</h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <form method="get">
      <label>Количество колонок: </label>
      <br>
      <input name='cols' type='text' value='<?= $cols ?>'>
      <br>
      <label>Количество строк: </label>
      <br>
      <input name='rows' type='text' value='<?= $rows ?>'>
      <br>
      <label>Цвет: </label>
      <br>
      <input name='color' type='color' value='<?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>' list="listColors">
	<datalist id="listColors">
		<option>#ff0000</option>
		<option>#00ff00</option>
		<option>#0000ff</option>
	</datalist>
      <br>
      <br>
      <input type='submit' value='Создать'>
    </form>
    <br>
    <!-- Таблица -->
    <?php getTable($cols, $rows, $color); ?>
    <!-- Таблица -->
    <!-- Область основного контента -->
  </section>
  <nav>
    <?php require __DIR__ . '/inc/menu.inc.php'; ?>
  </nav>
  <footer>
    <!-- Нижняя часть страницы -->
    <?php require __DIR__ . '/inc/bottom.inc.php'; ?>
    <!-- Нижняя часть страницы -->
  </footer>
</body>
</html>
