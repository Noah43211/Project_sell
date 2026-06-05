<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../Condatabase/database_shop.php';

// ฟังก์ชันแปลงวันที่เป็นรูปแบบ วัน เดือน(ภาษาไทย) พ.ศ.
function thaiDate($date) {
    $timestamp = strtotime($date);
    $day = date("j", $timestamp);
    $thaiMonths = [
        "", "มกราคม", "กุมภาพันธ์", "มีนาคม", "เมษายน",
        "พฤษภาคม", "มิถุนายน", "กรกฎาคม", "สิงหาคม",
        "กันยายน", "ตุลาคม", "พฤศจิกายน", "ธันวาคม"
    ];
    $monthIndex = intval(date("n", $timestamp));
    $month = $thaiMonths[$monthIndex];
    $year = intval(date("Y", $timestamp)) + 543;
    return $day . ' ' . $month . ' ' . $year;
}

if (!isset($_SESSION['id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['id'];

// -- Action: เพิ่มประเภทสินค้า --
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_category'])) {
    $category = trim($_POST["category"]);
    if ($category) {
        $checkStmt = $conn->prepare("SELECT COUNT(*) FROM category WHERE category_name = ?");
        $checkStmt->execute([$category]);
        if ($checkStmt->fetchColumn() == 0) {
            $insertStmt = $conn->prepare("INSERT INTO category (category_name) VALUES (?)");
            $insertStmt->execute([$category]);
        }
    }
    header("Location: admin_product.php");
    exit();
}

// -- Action: ลบประเภทสินค้า --
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['delete_category'])) {
    $delcat = intval($_POST["delete_category_id"]);
    if ($delcat > 0) {
        $delStmt = $conn->prepare("DELETE FROM category WHERE id = ?");
        $delStmt->execute([$delcat]);
    }
    header("Location: admin_product.php");
    exit();
}

// -- Pagination Setup --
$limit = 5;
$pageAll = isset($_GET['page_all']) && is_numeric($_GET['page_all']) ? intval($_GET['page_all']) : 1;
$pageLow = isset($_GET['page_low']) && is_numeric($_GET['page_low']) ? intval($_GET['page_low']) : 1;
$offsetAll = ($pageAll - 1) * $limit;
$offsetLow = ($pageLow - 1) * $limit;

try {
    // ทั้งหมด
    $countAll = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $totalPagesAll = ceil($countAll / $limit);
    $allStmt = $conn->prepare("SELECT * FROM products ORDER BY stock_date DESC LIMIT ? OFFSET ?");
    $allStmt->bindValue(1, $limit, PDO::PARAM_INT);
    $allStmt->bindValue(2, $offsetAll, PDO::PARAM_INT);
    $allStmt->execute();
    $resultAllProduct = $allStmt->fetchAll(PDO::FETCH_ASSOC);

    // ใกล้หมดสต๊อก
    $countLow = $conn->query("SELECT COUNT(*) FROM products WHERE stock < 5")->fetchColumn();
    $totalPagesLow = ceil($countLow / $limit);
    $lowStmt = $conn->prepare("SELECT * FROM products WHERE stock < 5 ORDER BY stock ASC, stock_date DESC LIMIT ? OFFSET ?");
    $lowStmt->bindValue(1, $limit, PDO::PARAM_INT);
    $lowStmt->bindValue(2, $offsetLow, PDO::PARAM_INT);
    $lowStmt->execute();
    $resultLowStock = $lowStmt->fetchAll(PDO::FETCH_ASSOC);

    // ประเภทสินค้า
    $catStmt = $conn->query("SELECT * FROM category ORDER BY category_name ASC");
    $categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("เกิดข้อผิดพลาด: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products | NK Pets Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body { font-family: 'IBM Plex Sans Thai', sans-serif; }
        .modal-bg { background: rgba(0, 0, 0, 0.25); }
        .btn-inactive { background-color: #ffffff; color: #1f2937; }
        .btn-active   { background-color: #2563eb;  color: #ffffff; }
        .btn-low-inactive { background-color: #ffffff; color: #1f2937; }
        .btn-low-active   { background-color: #dc2626; color: #ffffff; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<!-- Sidebar -->
<div class="fixed left-0 top-0 h-full w-56 bg-white shadow flex flex-col z-30">
    <div class="p-6 border-b flex items-center space-x-2">
        <span class="text-xl font-extrabold tracking-wide text-gray-800">NK Pets Shop</span>
    </div>
    <nav class="flex-1 px-2 pt-4">
        <a href="admin.php" class="flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-200 mb-1">
            <i class='bx bxs-dashboard mr-2'></i>Dashboard
        </a>
        <a href="admin_product.php" class="flex items-center px-3 py-2 rounded-lg bg-green-100 text-green-700 font-semibold mb-1">
            <i class='bx bx-store-alt mr-2'></i>Products
        </a>
        <a href="admin_order.php" class="flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-200 mb-1">
            <i class='bx bxs-package mr-2'></i>Orders
        </a>
        <a href="admin_user.php" class="flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-200">
            <i class='bx bx-group mr-2'></i>Users
        </a>
    </nav>
    <div class="p-4 border-t mt-auto">
        <a href="../logout.php" class="flex items-center text-red-600 hover:bg-red-50 px-3 py-2 rounded">
            <i class='bx bx-log-out-circle mr-2'></i>Logout
        </a>
    </div>
</div>
<!-- End Sidebar -->

<!-- Main Content -->
<div class="ml-56 p-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-5">
        <h1 class="text-2xl font-bold text-gray-900">Products</h1>
    </div>

    <div class="flex flex-col sm:flex-row items-center justify-between mb-3 gap-2">
        <div class="flex gap-2">
            <button id="btn-all-product" class="btn-inactive rounded-lg border px-4 py-2 font-semibold flex items-center">
                <i class="bx bx-list-ul mr-1"></i>สินค้าทั้งหมด
            </button>
            <button id="btn-low-stock" class="btn-low-inactive rounded-lg border px-4 py-2 font-semibold flex items-center relative">
                <i class="bx bx-error mr-1"></i>สินค้าใกล้หมดสต๊อก
                <?php if ($countLow > 0): ?>
                    <span class="absolute -top-2 -right-3 bg-red-600 text-white text-xs font-bold px-2 py-0.5 rounded-full border-2 border-white animate-pulse">
                        <?= $countLow ?>
                    </span>
                <?php endif; ?>
            </button>
        </div>
        <div class="flex gap-2">
            <button onclick="openCategoryModal()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class="bx bx-list-plus mr-2"></i>จัดการประเภท
            </button>
            <a href="add_product.php" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg flex items-center">
                <i class='bx bx-plus-circle mr-2'></i>เพิ่มสินค้าใหม่
            </a>
        </div>
    </div>

    <!-- สินค้าทั้งหมด -->
    <div id="all-products-table" class="hidden">
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <h2 class="text-lg font-bold mb-2 flex items-center">
                <i class='bx bx-list-ul mr-2'></i>สินค้าทั้งหมด
            </h2>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="p-2">ID</th>
                            <th class="p-2">ชื่อสินค้า</th>
                            <th class="p-2">รูปสินค้า</th>
                            <th class="p-2">ราคา</th>
                            <th class="p-2">รายละเอียด</th>
                            <th class="p-2">ประเภท</th>
                            <th class="p-2">สต๊อก</th>
                            <th class="p-2">วันที่นำเข้า</th>
                            <th class="p-2">วันหมดอายุ</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultAllProduct as $row): ?>
                        <tr class="border-b hover:bg-blue-50">
                            <td class="p-2"><?= htmlspecialchars($row['id']); ?></td>
                            <td class="p-2"><?= htmlspecialchars(mb_strimwidth($row['name'],0,30,'...','UTF-8')); ?></td>
                            <td class="p-2">
                                <img src="../<?= htmlspecialchars($row['image']); ?>" class="w-16 h-16 rounded object-cover">
                            </td>
                            <td class="p-2"><?= number_format($row['price'],2); ?> THB</td>
                            <td class="p-2"><?= htmlspecialchars(mb_strimwidth($row['description'],0,40,'...','UTF-8')); ?></td>
                            <td class="p-2"><?= htmlspecialchars($row['category']); ?></td>
                            <td class="p-2"><?= htmlspecialchars($row['stock']); ?></td>
                            <td class="p-2"><?= thaiDate($row['stock_date']); ?></td>
                            <td class="p-2"><?= thaiDate($row['expire_date']); ?></td>
                            <td class="p-2 flex gap-2">
                                <a href="edit_product.php?id=<?= $row['id']; ?>"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                <a href="delete_product.php?id=<?= $row['id']; ?>"
                                   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded"
                                   onclick="return confirmDelete(event,this)">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="mt-4 flex justify-center space-x-2">
                <?php for($i=1;$i<=$totalPagesAll;$i++): ?>
                <a href="?page_all=<?= $i ?>"
                   class="px-3 py-1 border rounded <?= $i=== $pageAll? 'bg-blue-600 text-white':'bg-white text-gray-700' ?>">
                   <?= $i ?>
                </a>
                <?php endfor; ?>
            </div>
        </div>
    </div>

    <!-- สินค้าใกล้หมดสต๊อก -->
    <div id="low-stock-table" class="hidden">
        <div class="bg-white rounded-xl shadow p-4 mb-6">
            <h2 class="text-lg font-bold text-red-600 mb-2 flex items-center">
                <i class='bx bx-error mr-2'></i>สินค้าใกล้หมดสต๊อก
            </h2>
            <?php if($countLow==0): ?>
                <div class="text-gray-500 text-center py-12">ยังไม่มีสินค้าใกล้หมดสต๊อก</div>
            <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="bg-red-50">
                            <th class="p-2">ID</th>
                            <th class="p-2">ชื่อสินค้า</th>
                            <th class="p-2">รูปสินค้า</th>
                            <th class="p-2">ราคา</th>
                            <th class="p-2">รายละเอียด</th>
                            <th class="p-2">ประเภท</th>
                            <th class="p-2">สต๊อก</th>
                            <th class="p-2">วันที่นำเข้า</th>
                            <th class="p-2">วันหมดอายุ</th>
                            <th class="p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($resultLowStock as $row): ?>
                        <tr class="border-b hover:bg-red-50">
                            <td class="p-2"><?= htmlspecialchars($row['id']); ?></td>
                            <td class="p-2"><?= htmlspecialchars(mb_strimwidth($row['name'],0,30,'...','UTF-8')); ?></td>
                            <td class="p-2">
                                <img src="../<?= htmlspecialchars($row['image']); ?>" class="w-16 h-16 rounded object-cover">
                            </td>
                            <td class="p-2"><?= number_format($row['price'],2); ?> THB</td>
                            <td class="p-2"><?= htmlspecialchars(mb_strimwidth($row['description'],0,40,'...','UTF-8')); ?></td>
                            <td class="p-2"><?= htmlspecialchars($row['category']); ?></td>
                            <td class="p-2"><?= htmlspecialchars($row['stock']); ?></td>
                            <td class="p-2"><?= thaiDate($row['stock_date']); ?></td>
                            <td class="p-2"><?= thaiDate($row['expire_date']); ?></td>
                            <td class="p-2 flex gap-2">
                                <a href="edit_product.php?id=<?= $row['id']; ?>"
                                   class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                                <a href="delete_product.php?id=<?= $row['id']; ?>"
                                   class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded"
                                   onclick="return confirmDelete(event,this)">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
            <div class="mt-4 flex justify-center space-x-2">
                <?php for($i=1;$i<=$totalPagesLow;$i++): ?>
                <a href="?page_low=<?= $i ?>"
                   class="px-3 py-1 border rounded <?= $i=== $pageLow? 'bg-red-600 text-white':'bg-white text-gray-700' ?>">
                   <?= $i ?>
                </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal เพิ่ม/ลบประเภทสินค้า -->
<div id="categoryModal" class="modal-bg fixed inset-0 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl shadow w-full max-w-md p-6 relative">
        <button onclick="closeCategoryModal()"
                class="absolute top-3 right-3 text-gray-500 hover:text-red-600 text-2xl">&times;</button>
        <h3 class="text-xl font-semibold mb-4 flex items-center">
            <i class='bx bx-list-plus mr-2'></i>จัดการประเภทสินค้า
        </h3>
        <form method="post" class="mb-6 space-y-3">
            <div>
                <label class="block text-gray-700">เพิ่มประเภทใหม่</label>
                <input type="text" name="category" required
                       class="mt-1 w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="ชื่อประเภทสินค้า">
            </div>
            <button type="submit" name="add_category"
                    class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                เพิ่มประเภท
            </button>
        </form>
        <form method="post" class="space-y-3">
            <div>
                <label class="block text-gray-700">ลบประเภทสินค้า</label>
                <select name="delete_category_id" required
                        class="mt-1 w-full px-3 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-red-500">
                    <option value="">-- เลือกประเภท --</option>
                    <?php foreach($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" name="delete_category"
                    class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700">
                ลบประเภท
            </button>
        </form>
    </div>
</div>

<script>
// เปิด/ปิด modal
function openCategoryModal() {
    document.getElementById('categoryModal').classList.remove('hidden');
}
function closeCategoryModal() {
    document.getElementById('categoryModal').classList.add('hidden');
}

// ปุ่มสลับตาราง
document.addEventListener('DOMContentLoaded', () => {
    const btnAll = document.getElementById('btn-all-product');
    const btnLow = document.getElementById('btn-low-stock');
    const tblAll = document.getElementById('all-products-table');
    const tblLow = document.getElementById('low-stock-table');

    // แสดงตารางทั้งหมดเป็นค่าเริ่มต้น
    btnAll.classList.replace('btn-inactive','btn-active');
    tblAll.classList.remove('hidden');

    btnAll.addEventListener('click', () => {
        btnAll.classList.replace('btn-inactive','btn-active');
        btnLow.classList.replace('btn-low-active','btn-low-inactive');
        tblAll.classList.remove('hidden');
        tblLow.classList.add('hidden');
    });
    btnLow.addEventListener('click', () => {
        btnLow.classList.replace('btn-low-inactive','btn-low-active');
        btnAll.classList.replace('btn-active','btn-inactive');
        tblLow.classList.remove('hidden');
        tblAll.classList.add('hidden');
    });
});

// ยืนยันการลบสินค้า
function confirmDelete(event, element) {
    Swal.fire({
        title: 'ยืนยันการลบสินค้า?',
        text: 'คุณต้องการลบสินค้าหรือไม่!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'ลบ',
        cancelButtonText: 'ยกเลิก',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = element.href;
        } else {
            event.preventDefault();
        }
    });
    return false;
}
</script>
</body>
</html>
