<?php
require_once "config.php";

$title = "Список виробників";

$manufacturers = $collection->distinct("manufacturer");
$manufacturersList = iterator_to_array($manufacturers);

$storageData = [
    'type' => 'manufacturers',
    'data' => $manufacturersList,
    'timestamp' => time()
];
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
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #333;
            padding: 5px 10px;
            background-color: #f2f2f2;
            border-radius: 3px;
            transition: background-color 0.3s;
        }
        .back-link:hover {
            background-color: #ddd;
        }
        ul {
            padding-left: 20px;
        }
        li {
            margin-bottom: 10px;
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

    </style>
</head>
<body>
    <div class="container">
        <a href="index.php" class="back-link">На головну</a>
        <h1><?php echo $title; ?></h1>
        
        <ul>
            <?php foreach ($manufacturersList as $manufacturer): ?>
                <li><?php echo $manufacturer; ?></li>
            <?php endforeach; ?>
        </ul>

    </div>
</body>
</html>