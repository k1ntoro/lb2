<?php
require_once "config.php";

$title = "Товари за ціновим діапазоном";

$minPrice = isset($_GET['min']) ? (int)$_GET['min'] : 1000;
$maxPrice = isset($_GET['max']) ? (int)$_GET['max'] : 5000;

$query = [
    'price' => [
        '$gte' => $minPrice,
        '$lte' => $maxPrice
    ]
];

$products = $collection->find($query);
$productsList = iterator_to_array($products);

$storageData = [
    'type' => 'priceRange',
    'min' => $minPrice,
    'max' => $maxPrice,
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
        form {
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        label {
            margin-right: 5px;
        }
        input[type="number"] {
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        button {
            padding: 5px 10px;
            background-color: black;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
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
        
        <form action="" method="GET">
            <label for="min">Мінімальна ціна:</label>
            <input type="number" id="min" name="min" value="<?php echo $minPrice; ?>" min="0">
            
            <label for="max">Максимальна ціна:</label>
            <input type="number" id="max" name="max" value="<?php echo $maxPrice; ?>" min="0">
            
            <button type="submit">Пошук</button>
        </form>
        
        <?php if (count($productsList) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>Назва товару</th>
                        <th>Виробник</th>
                        <th>Категорія</th>
                        <th>Ціна (грн)</th>
                        <th>Кількість на складі</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productsList as $product): ?>
                        <tr>
                            <td><?php echo $product['name']; ?></td>
                            <td><?php echo $product['manufacturer']; ?></td>
                            <td><?php echo $product['category']; ?></td>
                            <td><?php echo $product['price']; ?></td>
                            <td><?php echo $product['quantity']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Немає товарів у вказаному ціновому діапазоні.</p>
        <?php endif; ?>
       
    </div>

</body>
</html>