<?php
// استدعاء API لتسجيل المستخدم
if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['email'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $email = $_POST['email'];
    $register = json_decode(file_get_contents('http://localhost/api/auth.php?username=' . $username . '&password=' . $password . '&email=' . $email), true);
    if ($register['success']) {
        // تسجيل المستخدم بنجاح
        header('Location: login.php');
        exit;
    } else {
        // تسجيل المستخدم فشل
        echo 'خطأ في تسجيل المستخدم';
    }
}
?>
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل المستخدم</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <h1 class="text-3xl text-center mt-10">تسجيل المستخدم</h1>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <form action="" method="post">
            <label for="username" class="block text-lg font-bold mb-2">اسم المستخدم</label>
            <input type="text" id="username" name="username" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <label for="password" class="block text-lg font-bold mb-2">كلمة المرور</label>
            <input type="password" id="password" name="password" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <label for="email" class="block text-lg font-bold mb-2">البريد الإلكتروني</label>
            <input type="email" id="email" name="email" class="block w-full p-2 mb-4 border border-gray-400 rounded">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">تسجيل المستخدم</button>
        </form>
    </div>
    <script>
        // استدعاء API لتسجيل المستخدم ديناميكيا
        document.querySelector('form').addEventListener('submit', (e) => {
            e.preventDefault();
            const username = document.querySelector('#username').value;
            const password = document.querySelector('#password').value;
            const email = document.querySelector('#email').value;
            fetch('http://localhost/api/auth.php?username=' + username + '&password=' + password + '&email=' + email)
                .then(response => response.json())
                .then(data => console.log(data));
        });
    </script>
</body>
</html>