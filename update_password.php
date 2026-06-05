<?php
session_start();
include './Condatabase/database_shop.php';

if (!isset($_SESSION['id'])) {
    header('Location: ../index.php');
    exit;
}

$id = $_GET['id'] ?? $_SESSION['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phoneNumber = trim($_POST['phoneNumber'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // ย้ำอีกชั้น ป้องกัน user ปิด JS หรือ hack
    if (empty($new_password) || empty($confirm_password)) {
        echo "<script>
            alert('กรุณากรอกรหัสผ่านใหม่และยืนยันรหัสผ่าน');
            window.history.back();
        </script>";
        exit();
    }
    if ($new_password !== $confirm_password) {
        echo "<script>
            alert('รหัสผ่านใหม่และยืนยันรหัสผ่านไม่ตรงกัน');
            window.history.back();
        </script>";
        exit();
    }

    try {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET phoneNumber = :phone, address = :addr, password = :password WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':phone', $phoneNumber);
        $stmt->bindParam(':addr', $address);
        $stmt->bindParam(':password', $hashed_password);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            header("Location: profile.php?success=1");
            exit();
        } else {
            echo "<script>
                alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
                window.history.back();
            </script>";
            exit();
        }
    } catch (PDOException $e) {
        echo "<script>
            alert('เกิดข้อผิดพลาด: " . addslashes($e->getMessage()) . "');
            window.history.back();
        </script>";
        exit();
    }
}
$conn = null;
?>
