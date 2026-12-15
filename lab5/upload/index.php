<?php
declare(strict_types=1);

/**
 * Проверяет, является ли файл изображением по расширению.
 *
 * @param string $filename Имя файла
 * @return bool true, если файл является изображением
 */
function isImageFile(string $filename): bool
{
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
}

$images = [];
$items = scandir(__DIR__);
if ($items !== false) {
    foreach ($items as $item) {
        if ($item !== '.' && $item !== '..' && is_file(__DIR__ . '/' . $item) && isImageFile($item)) {
            $images[] = $item;
        }
    }
}
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .gallery figure {
            margin: 0;
            padding: 10px;
            background: #f5f5f5;
            border-radius: 8px;
            text-align: center;
        }
        .gallery img {
            max-width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 4px;
        }
        .gallery figcaption {
            margin-top: 8px;
            font-size: 0.9em;
            color: #555;
            word-break: break-word;
        }
    </style>
<link rel="stylesheet" href="../../style.css">
</head>
<body>

<h1>Галерея изображений</h1>

<?php if ($images === []): ?>
    <p>В каталоге пока нет изображений.</p>
<?php else: ?>
    <div class="gallery">
        <?php foreach ($images as $image): ?>
            <figure>
                <img src="<?= htmlspecialchars(rawurlencode($image), ENT_QUOTES, 'UTF-8') ?>"
                     alt="<?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?>">
                <figcaption><?= htmlspecialchars($image, ENT_QUOTES, 'UTF-8') ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<p><a href="../upload.php">Загрузить ещё файл</a></p>

</body>
</html>
