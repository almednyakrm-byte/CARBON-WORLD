<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// دالة جلب المنتجات
function getProducts() {
    // استعلام لجلب جميع المنتجات
    $query = 'SELECT * FROM product';
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = array();
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    return $products;
}

// دالة إضافة منتج
function addProduct($name, $price, $description) {
    // استعلام لإضافة منتج جديد
    $query = 'INSERT INTO product (name, price, description) VALUES (?, ?, ?)';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sss', $name, $price, $description);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة تحديث منتج
function updateProduct($id, $name, $price, $description) {
    // استعلام لتحديث منتج
    $query = 'UPDATE product SET name = ?, price = ?, description = ? WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('sssi', $name, $price, $description, $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// دالة حذف منتج
function deleteProduct($id) {
    // استعلام لحذف منتج
    $query = 'DELETE FROM product WHERE id = ?';
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->affected_rows > 0;
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $products = getProducts();
    echo json_encode($products);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    if (addProduct($name, $price, $description)) {
        echo json_encode(['message' => 'Product added successfully']);
    } else {
        echo json_encode(['message' => 'Failed to add product']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $price = $_PUT['price'];
    $description = $_PUT['description'];
    if (updateProduct($id, $name, $price, $description)) {
        echo json_encode(['message' => 'Product updated successfully']);
    } else {
        echo json_encode(['message' => 'Failed to update product']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    if (deleteProduct($id)) {
        echo json_encode(['message' => 'Product deleted successfully']);
    } else {
        echo json_encode(['message' => 'Failed to delete product']);
    }
}
?>