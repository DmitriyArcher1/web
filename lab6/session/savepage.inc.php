<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['visited_pages']) || !is_array($_SESSION['visited_pages'])) {
    $_SESSION['visited_pages'] = [];
}

$currentPage = basename((string) ($_SERVER['PHP_SELF'] ?? ''));
if ($currentPage !== '') {
    $_SESSION['visited_pages'][] = $currentPage;
}
?>
