<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/lib.inc.php';
require __DIR__ . '/inc/data.inc.php';

$num1 = '';
$num2 = '';
$operator = '+';
$result = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $num1 = trim(strip_tags((string) ($_POST['num1'] ?? '')));
    $num2 = trim(strip_tags((string) ($_POST['num2'] ?? '')));
    $operator = trim(strip_tags((string) ($_POST['operator'] ?? '+')));

    if (preg_match('/^-?\d+(?:\.\d+)?$/', $num1) !== 1 || preg_match('/^-?\d+(?:\.\d+)?$/', $num2) !== 1) {
        $error = 'Введите корректные числа.';
    } elseif (!in_array($operator, ['+', '-', '*', '/'], true)) {
        $error = 'Неизвестный оператор.';
    } else {
        $a = (float) $num1;
        $b = (float) $num2;
        if ($operator === '+') {
            $result = (string) ($a + $b);
        } elseif ($operator === '-') {
            $result = (string) ($a - $b);
        } elseif ($operator === '*') {
            $result = (string) ($a * $b);
        } elseif ($b == 0.0) {
            $error = 'На ноль делить нельзя.';
        } else {
            $result = (string) ($a / $b);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Калькулятор</title>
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
    <h1>Калькулятор школьника</h1>
    <!-- Заголовок -->
    <!-- Область основного контента -->
    <form action="<?= htmlspecialchars((string) ($_SERVER['REQUEST_URI'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" method="post">
      <label>Число 1:</label>
      <br>
      <input name="num1" type="number" step="any" inputmode="decimal" value="<?= htmlspecialchars($num1, ENT_QUOTES, 'UTF-8') ?>" required>
      <br>
      <label>Оператор:</label>
      <br>
      <select name="operator">
        <option value="+" <?= $operator === '+' ? 'selected' : '' ?>>+</option>
        <option value="-" <?= $operator === '-' ? 'selected' : '' ?>>-</option>
        <option value="*" <?= $operator === '*' ? 'selected' : '' ?>>*</option>
        <option value="/" <?= $operator === '/' ? 'selected' : '' ?>>/</option>
      </select>
      <br>
      <label>Число 2:</label>
      <br>
      <input name="num2" type="number" step="any" inputmode="decimal" value="<?= htmlspecialchars($num2, ENT_QUOTES, 'UTF-8') ?>" required>
      <br>
      <br>
      <input type="submit" value="Считать">
    </form>
    <?php if ($error !== ''): ?>
      <p><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php elseif ($result !== ''): ?>
      <h3>Результат: <?= htmlspecialchars($result, ENT_QUOTES, 'UTF-8') ?></h3>
    <?php endif; ?>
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
