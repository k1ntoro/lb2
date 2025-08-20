<?php
require_once "config.php";

$title = "Інтернет-магазин комп'ютерної техніки";
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .menu {
            display: flex;
            justify-content: space-around;
            margin: 20px 0;
            padding: 10px;
            background-color: #f2f2f2;
            border-radius: 5px;
        }
        .menu a {
            text-decoration: none;
            color: #333;
            padding: 10px 15px;
            border-radius: 3px;
            transition: background-color 0.3s;
        }
        .menu a:hover {
            background-color: #ddd;
        }
        .storage-container {
            margin-top: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .storage-container h3 {
            margin-top: 0;
        }
        #storage-data {
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $title; ?></h1>
        
        <div class="menu">
            <a href="manufacturers.php">Виробники</a>
            <a href="out_of_stock.php">Товари відсутні на складі</a>
            <a href="price_range.php">Товари за ціновим діапазоном</a>
        </div>
    </div>
</body>
</html>