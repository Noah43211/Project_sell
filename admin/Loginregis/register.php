<?php
// register.php ที่แก้ path เรียบร้อยสำหรับการใช้งานใน Loginregis/
require_once '../../Condatabase/database_shop.php'; // <- เปลี่ยนเป็น 2 จุด

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = trim($_POST['firstname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $role = $_POST['role'] ?? 'user';
    
    // Validate แบบพื้นฐาน
    if (!$firstname || !$email || !$phoneNumber || !$address || !$password) {
        echo '<script>alert("กรุณากรอกข้อมูลให้ครบถ้วน");history.back();</script>';
        exit;
    }
    
    // ตรวจสอบ Email ซ้ำ
    $stmt = $conn->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        echo '<script>alert("อีเมลนี้มีอยู่แล้ว");history.back();</script>';
        exit;
    }
    
    // Hash password
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    
    try {
        $stmt = $conn->prepare('INSERT INTO users (firstname, role, email, phoneNumber, address, password) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $firstname,
            $role,
            $email,
            $phoneNumber,
            $address,
            $hashPassword
        ]);
        echo '<script>alert("เพิ่มสมาชิกสำเร็จ");window.location.href="../admin_user.php";</script>';
    } catch (PDOException $e) {
        echo '<script>alert("เกิดข้อผิดพลาดในการบันทึกข้อมูล: ' . $e->getMessage() . '");history.back();</script>';
    }
}
?>
