<?php
session_start();
include './Condatabase/database_shop.php'; 

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if (!$conn) {
    die("Connection failed: Unable to connect to the database.");
}

if (isset($_POST['product_id'])) {
    $productId = $_POST['product_id'];

    // ตรวจสอบว่าในตะกร้ามีสินค้านี้หรือไม่
    if (isset($_SESSION['cart'][$productId])) {
        $quantity = $_SESSION['cart'][$productId];

        // อัปเดตจำนวนสินค้าในฐานข้อมูล
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->execute([$productId]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($product) {
            // เพิ่มจำนวนสินค้าที่ถูกลบกลับไปในฐานข้อมูล
            $newQuantity = $product['stock'] + $quantity;
            
            // อัปเดตข้อมูลสินค้าในฐานข้อมูล
            $updateStmt = $conn->prepare("UPDATE products SET stock = ? WHERE id = ?");
            $updateStmt->execute([$newQuantity, $productId]);
            
            // ลบสินค้าออกจากตะกร้า
            unset($_SESSION['cart'][$productId]);
        }
    }
}

// รีไดเร็กต์กลับไปที่หน้าตะกร้า
header("Location: shoping_cart.php");
exit;
?>
