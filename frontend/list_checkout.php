<?php
// استدعاء API للحصول على قائمة الدفع
$checkout = json_decode(file_get_contents('http://localhost/api/checkout.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الدفع</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl text-center mt-10">قائمة الدفع</h1>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <?php foreach ($checkout as $item) { ?>
            <div class="bg-white rounded shadow-md p-4 mb-4">
                <h2 class="text-lg font-bold"><?= $item['name'] ?></h2>
                <p class="text-gray-600"><?= $item['description'] ?></p>
            </div>
        <?php } ?>
    </div>
    <script>
        // استدعاء API للحصول على قائمة الدفع ديناميكيا
        fetch('http://localhost/api/checkout.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>