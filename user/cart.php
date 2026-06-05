<?php
session_start();
include '../Condatabase/database_shop.php';

function addToCart($productId, $quantity)
{
    global $conn;

    // ตรวจสอบว่าสินค้ามีอยู่หรือไม่
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = :product_id");
    $stmt->bindValue(':product_id', $productId, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product || $product['stock'] < $quantity) {
        return ['success' => false, 'message' => 'สินค้าหมดแล้ว'];
    }

    // เพิ่มสินค้าลงใน session cart
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } else {
        $_SESSION['cart'][$productId] = $quantity;
    }

    // อัปเดตสต๊อกสินค้า
    $update = $conn->prepare("UPDATE products SET stock = stock - :quantity WHERE id = :product_id");
    $update->bindValue(':quantity', $quantity, PDO::PARAM_INT);
    $update->bindValue(':product_id', $productId, PDO::PARAM_INT);
    $update->execute();

    // ดึงสต๊อกล่าสุด
    $checkStock = $conn->prepare("SELECT stock FROM products WHERE id = :product_id");
    $checkStock->bindValue(':product_id', $productId, PDO::PARAM_INT);
    $checkStock->execute();
    $updatedProduct = $checkStock->fetch(PDO::FETCH_ASSOC);
    $stockRemaining = $updatedProduct['stock'] ?? 0;

    // คำนวณจำนวนรวมของสินค้าในตะกร้า
    $cartCount = array_sum($_SESSION['cart']);

    return [
        'success' => true,
        'message' => 'เพิ่มสินค้าเรียบร้อย',
        'cart_count' => $cartCount,
        'stock_remaining' => $stockRemaining
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    $productId = $_POST['product_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;

    $result = addToCart($productId, $quantity);
    echo json_encode($result);
    exit();
}
