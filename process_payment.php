<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "ecom");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ตรวจสอบว่าผู้ใช้เข้าสู่ระบบหรือยัง
if (!isset($_SESSION['id'])) {
    header('Location: index.php');
    exit;
}

// รับข้อมูลจากฟอร์ม
$fullnames       = $_POST['fullname'];
$addresses       = $_POST['address'];
$phoneNumbers    = $_POST['phoneNumber'];
$productIds      = $_POST['product_ids'];
$productImage    = $_POST['product_image'];
$productNames    = $_POST['product_names'];
$productPrices   = $_POST['product_prices'];
$payment_method  = $_POST['payment_method'];
$total           = $_POST['total'];
$total2          = $_POST['total2'];
$quantt          = $_POST['quantt'];
$quantities      = $_POST['quantities'];
$status          = $_POST['status'];

// รับ date_storage จาก POST (เพิ่มตรงนี้)
$date_storage    = isset($_POST['date_storage']) ? $_POST['date_storage'] : date('Y-m-d');

// รับสลิป (บางฟอร์มอาจไม่ได้แนบสลิป)
$slip = isset($_FILES['slip']['name']) ? $_FILES['slip']['name'] : '';

// ถ้ามีสลิปให้อัปโหลด
if (!empty($slip)) {
    $targetDir = "slip/";
    $targetFile = $targetDir . basename($_FILES["slip"]["name"]);
    move_uploaded_file($_FILES["slip"]["tmp_name"], $targetFile);
}

// สร้างเลข order แบบ custom
$orderCustomNo   = 'SMK' . strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 8));
$user_id         = $_SESSION['id'];

// เตรียม SQL insert order
$sql = "INSERT INTO orders (fullname, address, phoneNumber, slip, user_id, payment, order_custom_no, total, quantt, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// วนลูปบันทึกคำสั่งซื้อ
foreach ($fullnames as $index => $fullname) {
    $stmt->bind_param(
        "ssssisssss",
        $fullnames[$index],
        $addresses[$index],
        $phoneNumbers[$index],
        $slip,
        $user_id,
        $payment_method[$index],
        $orderCustomNo,
        $total[$index],
        $quantt[$index],
        $status[$index]
    );
    $stmt->execute();

    // ได้ order_id ล่าสุด
    $orderId = $conn->insert_id;

    // insert รายการสินค้า
    $sqlItems = "INSERT INTO order_items (order_id, product_id, product_image, product_name, product_price, quantity) VALUES (?, ?, ?, ?, ?, ?)";
    $stmtItems = $conn->prepare($sqlItems);

    foreach ($productIds as $prodIndex => $productId) {
        $stmtItems->bind_param(
            "iissis",
            $orderId,
            $productIds[$prodIndex],
            $productImage[$prodIndex],
            $productNames[$prodIndex],
            $productPrices[$prodIndex],
            $quantities[$prodIndex]
        );
        $stmtItems->execute();
    }

    $stmtItems->close();
}

// บันทึก total รวมและ date_storage ในตาราง total_all
$sqlTotal = "INSERT INTO total_all (total, date_storage) VALUES (?, ?)";
$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->bind_param("ds", $total2, $date_storage); // d = double, s = string (date)
$stmtTotal->execute();
$stmtTotal->close();

// ล้างตะกร้า
unset($_SESSION['cart']);

// ปิด connection
$stmt->close();
$conn->close();

// ไปยังหน้าแสดงคำสั่งซื้อ
header('Location: user_order.php');
exit();
?>
