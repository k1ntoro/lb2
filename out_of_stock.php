<?php
require_once "config.php";

$title = "Товари відсутні на складі";

$outOfStockProducts = $collection->find(['quantity' => 0]);
$productsList = iterator_to_array($outOfStockProducts);

$storageData = [
    'type' => 'outOfStock',
    'data' => $productsList,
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
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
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
        
        <?php if (count($productsList) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Назва товару</th>
                        <th>Виробник</th>
                        <th>Категорія</th>
                        <th>Ціна (грн)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productsList as $product): ?>
                        <tr>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['manufacturer']; ?></td>
                            <td><?php echo $product['category']; ?></td>
                            <td><?php echo $product['price']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Немає товарів, відсутніх на складі.</p>
        <?php endif; ?>
       
    </div>

</body>
</html>