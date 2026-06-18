<?php
// استدعاء API للحصول على قائمة المستخدمين
$users = json_decode(file_get_contents('http://localhost/api/users.php'), true);
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المستخدمين</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl text-center mt-10">قائمة المستخدمين</h1>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <?php foreach ($users as $user) { ?>
            <div class="bg-white rounded shadow-md p-4 mb-4">
                <h2 class="text-lg font-bold"><?= $user['name'] ?></h2>
                <p class="text-gray-600"><?= $user['email'] ?></p>
            </div>
        <?php } ?>
    </div>
    <script>
        // استدعاء API للحصول على قائمة المستخدمين ديناميكيا
        fetch('http://localhost/api/users.php')
            .then(response => response.json())
            .then(data => console.log(data));
    </script>
</body>
</html>