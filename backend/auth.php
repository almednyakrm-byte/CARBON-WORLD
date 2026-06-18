<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = 'SELECT * FROM user WHERE username = ? AND password = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('ss', $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // إذا وجد المستخدم، قم بإنشاء جلسة
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        return true;
    } else {
        return false;
    }
}

// دالة تسجيل مستخدم
function register($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = 'INSERT INTO user (username, password, email) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $username, $password, $email);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة تسجيل خروج
function logout() {
    // حذف الجلسة
    session_unset();
    session_destroy();
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (login($username, $password)) {
            echo json_encode(['message' => 'Logged in successfully']);
        } else {
            echo json_encode(['message' => 'Invalid username or password']);
        }
    } elseif (isset($_POST['register'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        if (register($username, $password, $email)) {
            echo json_encode(['message' => 'Registered successfully']);
        } else {
            echo json_encode(['message' => 'Failed to register']);
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['logout'])) {
        logout();
        echo json_encode(['message' => 'Logged out successfully']);
    }
}
?>