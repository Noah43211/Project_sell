<?php
// Loginregis/edit_user.php - ตัวอย่างฟอร์มแก้ไขข้อมูลสมาชิก
require_once '../../Condatabase/database_shop.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userid = trim($_POST['userid'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    // ไม่รับ password จาก modal edit

    // validate ข้อมูลเบื้องต้น
    if (!$userid || !$firstname || !$email || !$phoneNumber || !$address) {
        echo '<script>alert("กรุณากรอกข้อมูลให้ครบถ้วน");history.back();</script>';
        exit;
    }
    // ตรวจสอบอีเมลซ้ำ (ยกเว้นตัวเอง)
    $stmt = $conn->prepare('SELECT COUNT(*) FROM users WHERE email = ? AND id != ?');
    $stmt->execute([$email, $userid]);
    if ($stmt->fetchColumn() > 0) {
        echo '<script>alert("อีเมลนี้ถูกใช้แล้ว");history.back();</script>';
        exit;
    }

    // update ข้อมูล
    try {
        $stmt = $conn->prepare('UPDATE users SET firstname=?, email=?, phoneNumber=?, address=? WHERE id=?');
        $stmt->execute([
            $firstname,
            $email,
            $phoneNumber,
            $address,
            $userid
        ]);
        echo '<script>alert("แก้ไขข้อมูลสำเร็จ");window.location.href="../admin_user.php";</script>';
    } catch (PDOException $e) {
        echo '<script>alert("เกิดข้อผิดพลาดในการอัปเดตข้อมูล: ' . $e->getMessage() . '");history.back();</script>';
    }
}
?>
