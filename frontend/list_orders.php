<?php
// استدعاء API للحصول على قائمة الطلبات
$orders = json_decode(file_get_contents('http://localhost/api/orders.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطلبات</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl text-center mt-10">قائمة الطلبات</h1>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <?php foreach ($orders as $order) { ?>
            <div class="bg-white rounded shadow-md p-4 mb-4">
                <h2 class="text-lg font-bold"><?= $order['name'] ?></h2>
                <p class="text-gray-600"><?= $order['description'] ?></p>
            </div>
        <?php } ?>
    </div>
    <script>
        // استدعاء API للحصول على قائمة الطلبات ديناميكيا
        fetch('http://localhost/api/orders.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>