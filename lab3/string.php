<?php
declare(strict_types=1);

$login = ' User ';
$password = 'megaP@ssw0rd';
$name = 'Дмитрий';
$email = 'dmitriy@selin.ru';
$code = '<?=$login?>';

/** Проверяет длину пароля, наличие заглавной и строчной латинских букв и цифры. */
function isStrongPassword(string $password): bool
{
	return mb_strlen($password, 'UTF-8') >= 8
		&& preg_match('/[A-Z]/', $password) === 1
		&& preg_match('/[a-z]/', $password) === 1
		&& preg_match('/[0-9]/', $password) === 1;
}

$login = strtolower(trim($login));
$name = mb_strtoupper(mb_substr($name, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($name, 1, null, 'UTF-8');
$validEmail = filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций обработки строк</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Использование функций обработки строк</h1>
	<p>Логин: <?= htmlspecialchars($login, ENT_QUOTES, 'UTF-8') ?></p>
	<p>Пароль: <?= isStrongPassword($password) ? 'соответствует требованиям' : 'слишком простой' ?></p>
	<p>Имя: <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></p>
	<p>Email: <?= $validEmail ? 'корректный' : 'некорректный' ?></p>
	<p>Код: <code><?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?></code></p>
</body>
</html>
