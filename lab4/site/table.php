<?php
declare(strict_types=1);
require_once __DIR__ . '/inc/lib.inc.php';
$cols = 0;
$rows = 0;
$color = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cols = abs((int) $_POST['cols']);
    $rows = abs((int) $_POST['rows']);
    $color = trim(strip_tags($_POST['color']));
}
$cols = $cols ? $cols : 10;
$rows = $rows ? $rows : 10;
$color = $color ? $color : '#ffff00';
?>
<!-- Область основного контента -->
<h3>Таблица умножения</h3>
<form action='<?=$_SERVER['REQUEST_URI']?>' method='POST'>
    <label>Количество колонок: </label>
    <br>
    <input name='cols' type='number' value='<?=htmlspecialchars((string)$cols)?>' required>
    <br>
    <label>Количество строк: </label>
    <br>
    <input name='rows' type='number' value='<?=htmlspecialchars((string)$rows)?>' required>
    <br>
    <label>Цвет: </label>
    <br>
    <input name='color' type='color' value='<?=htmlspecialchars($color)?>' list="listColors">
    <datalist id="listColors">
        <option>#ff0000</option>
        <option>#00ff00</option>
        <option>#0000ff</option>
    </datalist>
    <br>
    <br>
    <input type='submit' value='Создать'>
</form>
<br>
<!-- Таблица -->
<?php
drawTable($cols, $rows, $color);
?>
<!-- Таблица -->
<!-- Область основного контента -->
