<?php
declare(strict_types=1);

$status = '';
$subjectValue = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim(strip_tags((string) ($_POST['subject'] ?? '')));
    $body = trim(strip_tags((string) ($_POST['body'] ?? '')));
    $subjectValue = $subject;

    if ($subject === '' || $body === '') {
        $status = 'Заполните тему и содержание письма.';
    } else {
        $to = 'd.kartrajt@gmail.com';
        $headers = "MIME-Version: 1.0\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n"
            . "From: admin@center.ogu\r\n"
            . "Reply-To: admin@center.ogu\r\n";
        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        if (@mail($to, $encodedSubject, $body, $headers)) {
            $status = 'Письмо успешно отправлено.';
        } else {
            $status = 'Не удалось отправить письмо.';
        }
    }
}
?>
<!-- Область основного контента -->
<h3>Адрес</h3>
<address>123456 Москва, Малый Американский переулок 21</address>
<h3>Задайте вопрос</h3>
<?php if ($status !== ''): ?>
    <p><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>
<form action="<?= htmlspecialchars((string) ($_SERVER['REQUEST_URI'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" method="post">
    <label>Тема письма: </label>
    <br>
    <input name="subject" type="text" size="50" value="<?= htmlspecialchars($subjectValue, ENT_QUOTES, 'UTF-8') ?>">
    <br>
    <label>Содержание: </label>
    <br>
    <textarea name="body" cols="50" rows="10"></textarea>
    <br>
    <br>
    <input type="submit" value="Отправить">
</form>
<!-- Область основного контента -->
