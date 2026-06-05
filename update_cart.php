<?php 
session_start();  

function updateCart($productId, $quantity) { 
    $servername = "localhost"; 
    $username = "root"; 
    $password = ""; 
    $dbname = "ecom"; 

    $conn = new mysqli($servername, $username, $password, $dbname); 
    if ($conn->connect_error) { 
        die("Connection failed: " . $conn->connect_error); 
    } 

    // ดึง stock ปัจจุบัน
    $sql = "SELECT stock FROM products WHERE id = ?"; 
    $stmt = $conn->prepare($sql); 
    $stmt->bind_param("i", $productId); 
    $stmt->execute(); 
    $stmt->bind_result($currentStock); 
    $stmt->fetch(); 
    $stmt->close(); 

    // จำนวนในตะกร้าก่อนหน้า
    $currentQuantityInCart = isset($_SESSION['cart'][$productId]) ? $_SESSION['cart'][$productId] : 0;

    // ถ้าไม่ได้เปลี่ยนแปลงจำนวนเลย
    if ($quantity == $currentQuantityInCart) {
        $_SESSION['stock_error'] = "คุณยังไม่ได้เปลี่ยนแปลงจำนวนสินค้า";
        $conn->close();
        return;
    }

    // คำนวณส่วนต่าง
    $quantityChange = $quantity - $currentQuantityInCart;

    // ตรวจสอบสต๊อก (เฉพาะตอนเพิ่ม)
    if ($quantityChange > 0 && $quantityChange > $currentStock) {
        $_SESSION['stock_error'] = "ไม่สามารถเพิ่มสินค้าได้ สินค้าในสต๊อกเหลือเพียง $currentStock ชิ้น";
        $conn->close();
        return;
    }

    // อัปเดตตะกร้า
    $_SESSION['cart'][$productId] = $quantity;

    // อัปเดต stock เฉพาะกรณีมีการเปลี่ยนแปลง และไม่ทำให้ติดลบ
    if ($quantityChange != 0) {
        $newStock = $currentStock - $quantityChange;

        if ($newStock < 0) {
            $_SESSION['stock_error'] = "ไม่สามารถดำเนินการได้ สินค้าจะติดลบ";
            $conn->close();
            return;
        }

        $updateSql = "UPDATE products SET stock = ? WHERE id = ?"; 
        $updateStmt = $conn->prepare($updateSql); 
        $updateStmt->bind_param("ii", $newStock, $productId); 
        $updateStmt->execute(); 
        $updateStmt->close(); 
    }

    $conn->close(); 
} 

// ตรวจสอบการส่งฟอร์ม
if (isset($_POST['product_id']) && isset($_POST['quantity'])) { 
    $productId = (int)$_POST['product_id']; 
    $quantity = (int)$_POST['quantity']; 
    if ($quantity < 1) { 
        $quantity = 1; 
    } 
    updateCart($productId, $quantity); 
    header('Location: shoping_cart.php'); 
    exit(); 
}
