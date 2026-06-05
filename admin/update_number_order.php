<?php
// ตรวจสอบว่าเป็น POST request หรือไม่
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // รับค่าจากฟอร์ม
    $order_id = $_POST["order_id"] ?? null;
    $number_order = $_POST["orderNumber"] ?? '';
    $transport = $_POST["transport"] ?? '';

    if (!$order_id || !$number_order || !$transport || $transport === "กรุณาเลือก") {
        // redirect กลับไปพร้อม error
        header("Location: update_number_order.php?error=ข้อมูลไม่ครบถ้วน");
        exit;
    }

    try {
        // เชื่อมต่อฐานข้อมูลด้วย PDO
        $dsn = "mysql:host=localhost;dbname=ecom;charset=utf8mb4";
        $username = "root";
        $password = "";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ];
        $pdo = new PDO($dsn, $username, $password, $options);

        // เตรียมคำสั่ง SQL แบบ Prepared Statement
        $sql = "UPDATE orders SET orderNumber = ?, transport = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$number_order, $transport, $order_id]);

        // เสร็จสิ้น - redirect กลับมาที่หน้านี้พร้อมแจ้งเตือน
        header("Location: update_number_order.php?success=อัปเดตข้อมูลเรียบร้อยแล้ว");
        exit;

    } catch (PDOException $e) {
        header("Location: update_number_order.php?error=เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล");
        exit;
    }
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Order Status</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<script>
    // ดึงค่าจาก URL
    const urlParams = new URLSearchParams(window.location.search);
    const success = urlParams.get('success');
    const error = urlParams.get('error');

    if (success) {
        Swal.fire({
            icon: 'success',
            title: 'สำเร็จ',
            text: success,
            confirmButtonText: 'ตกลง'
        }).then(() => {
            window.location.href = "admin_order.php";
        });
    }

    if (error) {
        Swal.fire({
            icon: 'error',
            title: 'เกิดข้อผิดพลาด',
            text: error,
            confirmButtonText: 'ลองอีกครั้ง'
        }).then(() => {
            window.location.href = "admin_order.php";
        });
    }
</script>

</body>
</html>
