<?php
declare(strict_types=1);

$visitedPages = $_SESSION['visited_pages'] ?? [];
if (!is_array($visitedPages)) {
    $visitedPages = [(string) $visitedPages];
}
?>
<h2>Список посещённых страниц</h2>
<?php if ($visitedPages === []): ?>
    <p>Список пуст.</p>
<?php else: ?>
    <ul>
        <?php foreach ($visitedPages as $visitedPage): ?>
            <li><?= htmlspecialchars((string) $visitedPage, ENT_QUOTES, 'UTF-8') ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
