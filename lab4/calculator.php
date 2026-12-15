<?php declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Калькулятор</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<h1>Калькулятор</h1>

<?php
$num1 = null;
$num2 = null;
$operator = "+";
$result = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $rawNum1 = trim(strip_tags((string) ($_POST["num1"] ?? "")));
    $rawNum2 = trim(strip_tags((string) ($_POST["num2"] ?? "")));
    $operator = trim(strip_tags((string) ($_POST["operator"] ?? "+")));

    if (!is_numeric($rawNum1) || !is_numeric($rawNum2)) {
        $result = "Введите корректные числа";
    } elseif (!in_array($operator, ["+", "-", "*", "/"], true)) {
        $result = "Неизвестный оператор";
    } else {
        $num1 = (float) $rawNum1;
        $num2 = (float) $rawNum2;
        if ($operator === "+") {
            $result = (string) ($num1 + $num2);
        } elseif ($operator === "-") {
            $result = (string) ($num1 - $num2);
        } elseif ($operator === "*") {
            $result = (string) ($num1 * $num2);
        } elseif ($num2 == 0.0) {
            $result = "На ноль делить нельзя";
        } else {
            $result = (string) ($num1 / $num2);
        }
    }
}
if ($result !== null) {
    echo htmlspecialchars((string) $result, ENT_QUOTES, "UTF-8") . "<br>";
}
?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

<p><label for="num1">Число 1</label><br>
<input type="text" name="num1" id="num1" required value="<?=$num1?>"></p>

<p><label for="operator">Оператор</label><br>
<select name="operator" id="operator">
    <option value="+" <?php if ($operator == "+") {echo "selected";}?> >+</option>
    <option value="-" <?php if ($operator == "-") {echo "selected";}?>>-</option>
    <option value="*" <?php if ($operator == "*") {echo "selected";}?>>*</option>
    <option value="/" <?php if ($operator == "/") {echo "selected";}?>>/</option>
</select></p>

<p><label for="num2">Число 2</label><br>
<input type="text" name="num2" id="num2" required value="<?=$num2?>"></p>

<button type="submit">Считать!</button>

</form>

</body>
</html>