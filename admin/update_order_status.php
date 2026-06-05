<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $order_id = $_POST["order_id"];
    $order_status = $_POST["order_status"];

    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "ecom";
    $conn = new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $order_status, $order_id);
    $stmt->execute();

    $success = $stmt->affected_rows > 0;

    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Updating...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php if (isset($success) && $success): ?>
<script>
    Swal.fire({
        icon: "success",
        title: "อัปเดตสำเร็จ!",
        text: "สถานะคำสั่งซื้อถูกอัปเดตเรียบร้อยแล้ว",
        confirmButtonText: "ตกลง",
        confirmButtonColor: "#3085d6"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../admin/admin_order.php";

        }
    });
</script>
<?php else: ?>
<script>
    Swal.fire({
        icon: "error",
        title: "ไม่สามารถอัปเดตได้",
        text: "โปรดลองใหม่อีกครั้ง",
        confirmButtonText: "ตกลง",
        confirmButtonColor: "#d33"
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "../admin/admin_order.php";

        }
    });
</script>
<?php endif; ?>
</body>
</html>
