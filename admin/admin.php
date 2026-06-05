<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../Condatabase/database_shop.php';

// ตรวจสอบสิทธิ์ผู้ใช้
if (!isset($_SESSION['id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['id'];

// ฟังก์ชันแปลงวันที่เป็น วัน เดือน(ไทย) พ.ศ.
function thaiDate($date)
{
    $ts = strtotime($date);
    $day = date("j", $ts);
    $months = [
        "",
        "มกราคม",
        "กุมภาพันธ์",
        "มีนาคม",
        "เมษายน",
        "พฤษภาคม",
        "มิถุนายน",
        "กรกฎาคม",
        "สิงหาคม",
        "กันยายน",
        "ตุลาคม",
        "พฤศจิกายน",
        "ธันวาคม"
    ];
    $m = $months[intval(date("n", $ts))];
    $y = intval(date("Y", $ts)) + 543;
    return "$day $m $y";
}

// ฟังก์ชันแปลงเดือน ค.ศ. เป็น เดือน ปี (ไทย)
function thaiMonthYear($ym)
{
    $months = [
        "01" => "มกราคม", "02" => "กุมภาพันธ์", "03" => "มีนาคม", "04" => "เมษายน",
        "05" => "พฤษภาคม", "06" => "มิถุนายน", "07" => "กรกฎาคม", "08" => "สิงหาคม",
        "09" => "กันยายน", "10" => "ตุลาคม", "11" => "พฤศจิกายน", "12" => "ธันวาคม"
    ];
    $year = substr($ym, 0, 4) + 543;
    $month = $months[substr($ym, 5, 2)];
    return "$month $year";
}

// ฟังก์ชันแปลงสถานะออเดอร์เป็น badge
function getOrderStatusBadge($status)
{
    // สีต่างกันทุกสถานะ
    $map = [
        'รอตรวจสอบ'   => 'bg-yellow-400 text-yellow-900 border border-yellow-600',
        'รับของที่ร้าน' => 'bg-blue-400 text-white border border-blue-700',
        'ส่งแล้ว'      => 'bg-green-500 text-white border border-green-800',
        'ยกเลิก'      => 'bg-gray-500 text-white border border-gray-800',
        'รอชำระเงิน'   => 'bg-pink-400 text-white border border-pink-700',
        'สำเร็จ'      => 'bg-emerald-500 text-white border border-emerald-900',
        'รอจัดส่ง'     => 'bg-orange-400 text-white border border-orange-700',
    ];
    return $map[trim($status)] ?? 'bg-gray-200 text-gray-900 border border-gray-400';
}

// ฟังก์ชันแสดง badge สิทธิ์ผู้ใช้
function getRoleBadge($role)
{
    if ($role === 'admin') {
        return '<span class="px-2 py-1 rounded role-badge-admin">เจ้าของร้าน</span>';
    } else {
        return '<span class="px-2 py-1 rounded role-badge-user">ลูกค้า</span>';
    }
}

// ดึงข้อมูล
try {
    // สินค้าทั้งหมด
    $stmt = $conn->query("SELECT * FROM products");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // ลูกค้าทั้งหมด
    $stmt = $conn->query("SELECT * FROM users");
    $allUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // ประเภทสินค้า
    $stmt = $conn->query("SELECT * FROM category ORDER BY category_name");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // ออเดอร์ทั้งหมด
    $stmt = $conn->query("SELECT * FROM orders");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // สินค้าขายดี 5 อันดับ
    $sql = "SELECT p.id,p.name,p.image,IFNULL(SUM(oi.quantity),0) sold_qty
            FROM products p
            LEFT JOIN order_items oi ON p.id=oi.product_id
            GROUP BY p.id
            HAVING sold_qty>0
            ORDER BY sold_qty DESC LIMIT 5";
    $bestStmt = $conn->query($sql);
    $bestProducts = $bestStmt->fetchAll(PDO::FETCH_ASSOC);
    // ------------------ สินค้าขายไม่ดี (Bottom 5) -------------------
    $bestProductIds = array_column($bestProducts, 'id');
    $excludeBest = '';
    if (!empty($bestProductIds)) {
        $excludeBest = 'WHERE p.id NOT IN (' . implode(',', array_map('intval', $bestProductIds)) . ')';
    }

    $sqlWorst = "
    SELECT 
        p.id,
        p.name,
        p.image,
        IFNULL(SUM(oi.quantity), 0) AS sold_qty
    FROM products p
    LEFT JOIN order_items oi ON p.id = oi.product_id
    $excludeBest
    GROUP BY p.id
    ORDER BY sold_qty ASC, p.id ASC
    LIMIT 5
";
    $stmt = $conn->prepare($sqlWorst);
    $stmt->execute();
    $worstProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // ----------------- ยอดขายรวมเฉพาะเดือนปัจจุบัน -----------------
    $thisMonth = date('Y-m'); // เช่น 2024-05
    $stmt = $conn->prepare("SELECT SUM(total) AS sum_total FROM total_all WHERE DATE_FORMAT(date_storage, '%Y-%m') = ?");
    $stmt->execute([$thisMonth]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalSum = number_format($row['sum_total'] ?? 0, 2);

    // ----------- ยอดขายแยกตามเดือน สำหรับ modal --------------
    $stmt = $conn->query("SELECT DATE_FORMAT(date_storage, '%Y-%m') AS ym, SUM(total) AS month_total
                          FROM total_all
                          GROUP BY ym
                          ORDER BY ym DESC");
    $allMonths = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // นับประเภทสินค้า
    $pCount = count($categories);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Admin Dashboard | NK Pets Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai&display=swap" rel="stylesheet" />
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            font-family: 'IBM Plex Sans Thai', sans-serif;
        }
        .sidebar-bg {
            background: #fff;
        }
        .sidebar-item:hover {
            background: #f3f4f6;
        }
        /* สี badge สำหรับ role */
        .role-badge-admin {
            background: #7c3aed;
            color: #fff;
            border: 1px solid #5b21b6;
            font-weight: bold;
            box-shadow: 0 2px 6px #d1c4e9;
        }
        .role-badge-user {
            background: #60a5fa;
            color: #fff;
            border: 1px solid #2563eb;
            font-weight: bold;
            box-shadow: 0 2px 6px #bae6fd;
        }
        /* ปรับแต่ง badge สถานะ */
        .order-status-badge {
            font-weight: bold;
            letter-spacing: 1px;
            font-size: 0.95rem;
        }
    </style>
</head>

<body class="bg-gray-100 min-h-screen">

    <!-- Sidebar -->
    <div class="fixed top-0 left-0 h-full w-56 sidebar-bg shadow flex flex-col z-30">
        <div class="p-6 border-b">
            <span class="text-xl font-extrabold">NK Pets Shop</span>
        </div>
        <nav class="flex-1 px-2 py-4">
            <a href="admin.php" class="flex items-center px-3 py-2 rounded-lg sidebar-item mb-1 text-gray-700">
                <i class='bx bxs-dashboard mr-2'></i>Dashboard
            </a>
            <a href="admin_product.php" class="flex items-center px-3 py-2 rounded-lg sidebar-item mb-1 text-gray-700 hover:bg-gray-200">
                <i class='bx bx-store-alt mr-2'></i>Products
            </a>
            <a href="admin_order.php" class="flex items-center px-3 py-2 rounded-lg sidebar-item mb-1 text-gray-700 hover:bg-gray-200">
                <i class='bx bxs-package mr-2'></i>Orders
            </a>
            <a href="admin_user.php" class="flex items-center px-3 py-2 rounded-lg sidebar-item text-gray-700 hover:bg-gray-200">
                <i class='bx bx-group mr-2'></i>Users
            </a>
        </nav>
        <div class="p-4 border-t mt-auto">
            <a href="../logout.php" class="flex items-center text-red-600 px-3 py-2 rounded hover:bg-red-50">
                <i class='bx bx-log-out-circle mr-2'></i>Logout
            </a>
        </div>
    </div>
    <!-- End Sidebar -->

    <!-- Main -->
    <div class="ml-56 p-8">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <!-- Stats -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 rounded-lg shadow flex items-center">
                <i class='bx bx-category-alt text-3xl text-blue-600'></i>
                <div class="ml-4">
                    <p class="text-2xl font-bold"><?= $pCount ?></p>
                    <p class="text-gray-500">ประเภทสินค้า</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow flex items-center cursor-pointer" data-bs-toggle="modal" data-bs-target="#bestModal">
                <i class='bx bxs-star text-3xl text-green-600'></i>
                <div class="ml-4">
                    <p class="text-xl font-bold">สินค้าขายดี</p>
                    <p class="text-gray-500">รายละเอียด</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow flex items-center cursor-pointer" data-bs-toggle="modal" data-bs-target="#worstModal">
                <i class='bx bx-star text-3xl text-red-600'></i>
                <div class="ml-4">
                    <p class="text-xl font-bold">สินค้าขายไม่ดี</p>
                    <p class="text-gray-500">รายละเอียด</p>
                </div>
            </div>
            <div class="bg-white p-4 rounded-lg shadow flex items-center cursor-pointer" data-bs-toggle="modal" data-bs-target="#salesModal">
                <i class='bx bx-dollar-circle text-3xl text-indigo-600'></i>
                <div class="ml-4">
                    <p class="text-xl font-bold"><?= $totalSum ?> THB</p>
                    <p class="text-gray-500">
                        ยอดขายเดือนนี้ (<?= thaiMonthYear(date('Y-m')) ?>)
                    </p>
                </div>
            </div>
        </div>

        <!-- Orders & Users -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Orders -->
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">ชื่อ-นามสกุล</th>
                            <th class="p-3">รหัสออเดอร์</th>
                            <th class="p-3">ราคา</th>
                            <th class="p-3">จำนวน</th>
                            <th class="p-3">สถานะ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3"><?= htmlspecialchars($o['fullname']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($o['order_custom_no']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($o['total']) ?> THB</td>
                                <td class="p-3"><?= htmlspecialchars($o['quantt']) ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-1 rounded order-status-badge <?php echo getOrderStatusBadge($o['status']); ?>">
                                        <?= htmlspecialchars($o['status']) ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <!-- Users -->
            <div class="bg-white rounded-lg shadow overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">ชื่อ</th>
                            <th class="p-3">อีเมล</th>
                            <th class="p-3">สิทธิ์</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allUsers as $u): ?>
                            <tr class="border-b hover:bg-gray-50">
                                <td class="p-3"><?= htmlspecialchars($u['id']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($u['firstname']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($u['email']) ?></td>
                                <td class="p-3"><?= getRoleBadge($u['role']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Best Products Modal -->
    <div class="modal fade" id="bestModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-green-600 text-white">
                    <h5 class="modal-title">สินค้าขายดี</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul class="divide-y divide-gray-200">
                        <?php if ($bestProducts): foreach ($bestProducts as $p): ?>
                                <li class="py-2 flex items-center">
                                    <img src="../<?= htmlspecialchars($p['image']) ?>" class="w-10 h-10 rounded mr-3">
                                    <span class="flex-1"><?= htmlspecialchars($p['name']) ?></span>
                                    <span class="px-2 py-1 bg-green-200 text-green-800 rounded"><?= $p['sold_qty'] ?> ชิ้น</span>
                                </li>
                            <?php endforeach;
                        else: ?>
                            <li class="py-4 text-center text-gray-500">ไม่มีข้อมูลสินค้าขายดี</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Worst Products Modal -->
    <div class="modal fade" id="worstModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header" style="background:#9d174d;color:#fff;">
                    <h5 class="modal-title">สินค้าขายไม่ดี</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <ul class="divide-y divide-gray-200">
                        <?php if ($worstProducts): foreach ($worstProducts as $p): ?>
                                <li class="py-2 flex items-center">
                                    <img src="../<?= htmlspecialchars($p['image']) ?>" class="w-10 h-10 rounded mr-3">
                                    <span class="flex-1"><?= htmlspecialchars($p['name']) ?></span>
                                    <span class="px-2 py-1" style="background:#fcd34d;color:#9d174d;border-radius:0.25rem;">
                                        <?= $p['sold_qty'] ?> ชิ้น
                                    </span>
                                </li>
                            <?php endforeach;
                        else: ?>
                            <li class="py-4 text-center text-gray-500">ไม่มีข้อมูลสินค้าขายไม่ดี</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Sales Modal -->
    <div class="modal fade" id="salesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-indigo-600 text-white">
                    <h5 class="modal-title">ยอดขายรายเดือนย้อนหลัง</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <div class="mb-3 text-lg font-bold">ยอดขายรายเดือน</div>
                    <table class="table table-bordered text-sm mx-auto">
                        <thead>
                            <tr>
                                <th>เดือน</th>
                                <th>ยอดขาย (THB)</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($allMonths): ?>
                            <?php foreach ($allMonths as $m): ?>
                                <tr>
                                    <td><?= thaiMonthYear($m['ym']) ?></td>
                                    <td><?= number_format($m['month_total'], 2) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center text-gray-500">ไม่มีข้อมูล</td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
