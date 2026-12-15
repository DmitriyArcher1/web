<?php
declare(strict_types=1);

/**
 * Очищает значение, полученное из формы.
 *
 * @param mixed $value Значение поля формы
 * @return string Очищенная строка
 */
function cleanInput(mixed $value): string
{
    return trim(strip_tags((string) $value));
}

$dataFile = __DIR__ . '/db/users.txt';
$message = '';

if (!is_dir(__DIR__ . '/db')) {
    mkdir(__DIR__ . '/db', 0755, true);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fname = cleanInput($_POST['fname'] ?? '');
    $lname = cleanInput($_POST['lname'] ?? '');

    if ($fname === '' || $lname === '') {
        $message = 'Заполните имя и фамилию.';
    } else {
        $entry = $fname . ' ' . $lname . PHP_EOL;
        if (file_put_contents($dataFile, $entry, FILE_APPEND | LOCK_EX) !== false) {
            $message = 'Запись добавлена.';
        } else {
            $message = 'Не удалось сохранить запись.';
        }
    }
}

$lines = is_file($dataFile)
    ? (file($dataFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [])
    : [];
$fileSize = is_file($dataFile) ? (int) filesize($dataFile) : 0;
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Работа с файлами</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Заполните форму</h1>

<?php if ($message !== ''): ?>
    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<form method="post" action="file.php">
    Имя: <input type="text" name="fname"><br>
    Фамилия: <input type="text" name="lname"><br>
    <br>
    <input type="submit" value="Отправить!">
</form>

<hr>
<pre><?php foreach ($lines as $index => $line): ?><?= $index + 1 ?> <?= htmlspecialchars($line, ENT_QUOTES, 'UTF-8') ?>
<br><?php endforeach; ?></pre>
<p>Размер файла: <?= $fileSize ?> байт</p>

</body>
</html>
