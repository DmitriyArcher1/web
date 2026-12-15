<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Лабораторные работы по PHP</title>
	<link rel="stylesheet" href="./style.css">
	<style>
		body {
			font-family: Arial, sans-serif;
			max-width: 600px;
			margin: 50px auto;
			padding: 20px;
		}
		h1 {
			text-align: center;
		}
		.labs {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 20px;
			margin-top: 30px;
		}
		.lab-card {
			display: block;
			padding: 40px 20px;
			background: #f0f0f0;
			border-radius: 8px;
			text-align: center;
			text-decoration: none;
			color: #333;
			font-size: 1.2em;
			font-weight: bold;
			transition: background 0.2s, transform 0.1s;
		}
		.lab-card:hover {
			background: #e0e0e0;
			transform: scale(1.03);
		}
		.lab-card small {
			display: block;
			font-weight: normal;
			font-size: 0.8em;
			margin-top: 8px;
			color: #666;
		}
	</style>
</head>
<body>
	<h1 class="title__lab">Лабораторные работы</h1>
	<h3 class="second-title__lab">Web-программирование</h3>
	<h4 class="third-title__lab">Выберите лабораторную работу и просмотрите её</h4>
	<div class="labs">
		<a class="lab-card" href="lab1/index.php">
			Лабораторная работа 1
			<small>Переменные, if-else, switch, константы, массивы</small>
		</a>
		<a class="lab-card" href="lab2/index.php">
			Лабораторная работа 2
			<small>Циклы, таблицы, меню, функции, map</small>
		</a>
		<a class="lab-card" href="lab3/index.php">
			Лабораторная работа 3
			<small>Дата, строки, константы, функции модулей, макет сайта</small>
		</a>
		<a class="lab-card" href="lab4/index.php">
			Лабораторная работа 4
			<small>Обработка форм</small>
		</a>
		<a class="lab-card" href="lab5/index.php">
			Лабораторная работа 5
			<small>Файлы, загрузка, каталоги, e-mail</small>
		</a>
		<a class="lab-card" href="lab6/index.php">
			Лабораторная работа 6
			<small>HTTP: cookie, сессии</small>
		</a>
		<a class="lab-card" href="lab7/index.php">
			Лабораторная работа 7
			<small>Объектно-ориентированное программирование</small>
		</a>
		<a class="lab-card" href="lab8/index.php">
			Лабораторная работа 8
			<small>Гостевая книга на MySQL</small>
		</a>
	</div>
</body>
</html>
