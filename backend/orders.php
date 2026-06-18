<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب الطلبات
function getOrders() {
    // استعلام لجلب جميع الطلبات
    $query = 'SELECT * FROM order_table';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $orders = array();
    while ($row = $result->fetch_assoc()) {
        $orders[] = $row;
    }
    return $orders;
}

// دالة إضافة طلب
function addOrder($user_id, $product_id, $quantity) {
    // استعلام لإضافة طلب جديد
    $query = 'INSERT INTO order_table (user_id, product_id, quantity) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iii', $user_id, $product_id, $quantity);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة تحديث طلب
function updateOrder($id, $user_id, $product_id, $quantity) {
    // استعلام لتحديث طلب
    $query = 'UPDATE order_table SET user_id = ?, product_id = ?, quantity = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('iiii', $user_id, $product_id, $quantity, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة حذف طلب
function deleteOrder($id) {
    // استعلام لحذف طلب
    $query = 'DELETE FROM order_table WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $orders = getOrders();
    echo json_encode($orders);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_POST['user_id'];
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];
    if (addOrder($user_id, $product_id, $quantity)) {
        echo json_encode(['message' => 'Order added successfully']);
    } else {
        echo json_encode(['message' => 'Failed to add order']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $user_id = $_PUT['user_id'];
    $product_id = $_PUT['product_id'];
    $quantity = $_PUT['quantity'];
    if (updateOrder($id, $user_id, $product_id, $quantity)) {
        echo json_encode(['message' => 'Order updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update order']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteOrder($id)) {
        echo json_encode(['message' => 'Order deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete order']);
    }
}
?>