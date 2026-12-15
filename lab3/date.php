<?php
declare(strict_types=1);

date_default_timezone_set('Europe/Moscow');
setlocale(LC_ALL, 'ru_RU.UTF-8');
$now = time();
$hour = getdate($now)['hours'];

// Пример даты рождения: замените день, месяц и год на свои.
$birthday = mktime(0, 0, 0, 2, 22, 2007);
$nextBirthday = mktime(0, 0, 0, (int) date('n', $birthday), (int) date('j', $birthday), (int) date('Y', $now));
if ($nextBirthday < $now) {
	$nextBirthday = mktime(0, 0, 0, (int) date('n', $birthday), (int) date('j', $birthday), (int) date('Y', $now) + 1);
}
$remaining = $nextBirthday - $now;
$days = intdiv($remaining, 86400);
$hours = intdiv($remaining % 86400, 3600);
$minutes = intdiv($remaining % 3600, 60);
$seconds = $remaining % 60;

if ($hour >= 0 && $hour < 6) {
	$welcome = 'Доброй ночи';
} elseif ($hour >= 6 && $hour < 12) {
	$welcome = 'Доброе утро';
} elseif ($hour >= 12 && $hour < 18) {
	$welcome = 'Добрый день';
} elseif ($hour >= 18 && $hour <= 23) {
	$welcome = 'Добрый вечер';
} else {
	$welcome = 'Доброй ночи';
}

$formatter = datefmt_create('ru_RU', IntlDateFormatter::FULL, IntlDateFormatter::MEDIUM,
	date_default_timezone_get(), IntlDateFormatter::GREGORIAN,
	"'Сегодня' d MMMM y 'года,' EEEE HH:mm:ss");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Использование функций даты и времени</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>
	<h1>Использование функций даты и времени</h1>
	<p><?= $welcome ?></p>
	<p><?= htmlspecialchars(datefmt_format($formatter, $now), ENT_QUOTES, 'UTF-8') ?></p>
	<p>До моего дня рождения осталось <?= $days ?> дней, <?= $hours ?> часов, <?= $minutes ?> минут и <?= $seconds ?> секунд.</p>
</body>
</html>
