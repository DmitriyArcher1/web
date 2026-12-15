<?php
declare(strict_types=1);

use App\Classes\SuperUser;
use App\Classes\User;

/**
 * Автоматически загружает классы из пространства имён App\Classes.
 *
 * @param string $className Полное имя класса
 * @return void
 */
function autoloadClasses(string $className): void
{
    $prefix = 'App\\Classes\\';
    if (strncmp($className, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relativeClass = substr($className, strlen($prefix));
    $file = __DIR__ . '/src/Classes/' . str_replace('\\', '/', $relativeClass) . '.php';
    if (is_file($file)) {
        require $file;
    }
}

spl_autoload_register('autoloadClasses');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Пользователи</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<h1>Пользователи</h1>
<?php
$user1 = new User('Иван Иванов', 'ivan', 'pass1');
$user2 = new User('Петр Петров', 'petr', 'pass2');
$user3 = new User('Анна Смирнова', 'anna', 'pass3');

$user1->showInfo();
echo '<br>';
$user2->showInfo();
echo '<br>';
$user3->showInfo();
echo '<br>';

$user = new SuperUser('Администратор', 'admin', 'adminpass', 'administrator');
$user->showInfo();

// Явно удаляем объекты до закрытия HTML, чтобы деструкторы не выводили текст после </html>
unset($user1, $user2, $user3, $user);
?>
</body>
</html>
