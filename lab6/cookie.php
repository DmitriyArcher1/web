<?php
declare(strict_types=1);

$visits = isset($_COOKIE['visits']) ? (int) $_COOKIE['visits'] : 0;
$isFirstVisit = !isset($_COOKIE['visits']);
$visits++;

$lastVisit = '';
if (isset($_COOKIE['last_visit'])) {
    $lastVisit = htmlspecialchars(trim((string) $_COOKIE['last_visit']), ENT_QUOTES, 'UTF-8');
}

$currentVisit = date('d-m-Y H:i:s');
$expires = time() + 86400;

setcookie('visits', (string) $visits, [
    'expires' => $expires,
    'path' => '/',
]);
setcookie('last_visit', $currentVisit, [
    'expires' => $expires,
    'path' => '/',
]);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Последний визит</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Последний визит</h1>

<?php if ($isFirstVisit): ?>
    <p>Добро пожаловать!</p>
<?php else: ?>
    <p>Вы зашли на страницу <?= $visits ?> раз</p>
    <p>Последнее посещение: <?= htmlspecialchars($lastVisit, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

</body>
</html>
