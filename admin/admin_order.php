<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

try {
    $conn = new PDO("mysql:host=localhost;dbname=ecom", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (!isset($_SESSION['id']) || $_SESSION['user_role'] !== 'admin') {
        header("Location: login.php");
        exit();
    }

    $user_id = $_SESSION['id'];
    // ดึงออเดอร์ทั้งหมด
    $stmt = $conn->query("SELECT * FROM orders ORDER BY id DESC");
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // สร้างอาร์เรย์ตาม status
    $allOrders       = array_filter($orders, fn($o) => !in_array($o['status'], ['จัดส่งสำเร็จ', 'รับของที่ร้านเรียบร้อย']));
    $pendingOrders   = array_filter($orders, fn($o) => $o['status'] === 'รอตรวจสอบ');
    $prepareOrders   = array_filter($orders, fn($o) => $o['status'] === 'ผู้ส่งกำลังเตรียมจัดส่ง');
    $shippingOrders  = array_filter($orders, fn($o) => $o['status'] === 'อยู่ระหว่างจัดส่ง');
    $successOrders   = array_filter($orders, fn($o) => in_array($o['status'], ['จัดส่งสำเร็จ', 'รับของที่ร้านเรียบร้อย']));

    // สรุปจำนวน
    $countAll       = count($allOrders);
    $countPending   = count($pendingOrders);
    $countPrepare   = count($prepareOrders);
    $countShipping  = count($shippingOrders);
    $countSuccess   = count($successOrders);

    // ส่งข้อมูลทุกกลุ่มไป JS
    $orders_json = [
        'all'      => array_values($allOrders),
        'pending'  => array_values($pendingOrders),
        'prepare'  => array_values($prepareOrders),
        'shipping' => array_values($shippingOrders),
        'success'  => array_values($successOrders)
    ];

} catch (PDOException $e) {
    echo "Connection failed: ".$e->getMessage();
    exit();
}
?>
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Orders | NK Pets Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'IBM Plex Sans Thai', sans-serif; }
    .card-active { border: 2px solid #2563eb; background: #eff6ff; }
    .status-chip { display: inline-block; border-radius: 0.5rem; padding: 0.15rem 0.7rem; font-size: 0.9rem; }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">

  <!-- Sidebar -->
  <div class="fixed left-0 top-0 h-full w-56 bg-white shadow flex flex-col z-30">
    <div class="p-6 border-b flex items-center">
      <span class="text-xl font-extrabold text-gray-800">NK Pets Shop</span>
    </div>
    <nav class="flex-1 px-2 pt-4">
      <a href="admin.php" class="flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-200 mb-1">
        <i class='bx bxs-dashboard mr-2'></i>Dashboard
      </a>
      <a href="admin_product.php" class="flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-200 mb-1">
        <i class='bx bx-store-alt mr-2'></i>Products
      </a>
      <a href="admin_order.php" class="flex items-center px-3 py-2 rounded-lg bg-green-100 text-green-700 font-semibold mb-1">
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

  <!-- Main Content -->
  <div class="ml-56 p-8">
    <nav><i class='bx bx-menu text-2xl'></i></nav>
    <main class="mt-4">
      <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Orders</h1>
      </div>

      <!-- Metrics Cards -->
      <div id="order-cards" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="card-order cursor-pointer bg-white rounded-lg shadow p-4 flex items-center gap-3 card-active" data-status="all">
          <i class='bx bxs-basket text-3xl text-blue-600'></i>
          <div>
            <h3 class="text-xl font-semibold"><?= $countAll ?></h3>
            <p class="text-gray-600">ออเดอร์ทั้งหมด</p>
          </div>
        </div>
        <div class="card-order cursor-pointer bg-white rounded-lg shadow p-4 flex items-center gap-3" data-status="pending">
          <i class='bx bx-show-alt text-3xl text-yellow-500'></i>
          <div>
            <h3 class="text-xl font-semibold"><?= $countPending ?></h3>
            <p class="text-gray-600">รอตรวจสอบ</p>
          </div>
        </div>
        <div class="card-order cursor-pointer bg-white rounded-lg shadow p-4 flex items-center gap-3" data-status="prepare">
          <i class='bx bx-package text-3xl text-purple-500'></i>
          <div>
            <h3 class="text-xl font-semibold"><?= $countPrepare ?></h3>
            <p class="text-gray-600">เตรียมจัดส่ง</p>
          </div>
        </div>
        <div class="card-order cursor-pointer bg-white rounded-lg shadow p-4 flex items-center gap-3" data-status="shipping">
          <i class='bx bxs-car-garage text-3xl text-indigo-500'></i>
          <div>
            <h3 class="text-xl font-semibold"><?= $countShipping ?></h3>
            <p class="text-gray-600">อยู่ระหว่างจัดส่ง</p>
          </div>
        </div>
        <div class="card-order cursor-pointer bg-white rounded-lg shadow p-4 flex items-center gap-3" data-status="success">
          <i class='bx bx-check-square text-3xl text-green-600'></i>
          <div>
            <h3 class="text-xl font-semibold"><?= $countSuccess ?></h3>
            <p class="text-gray-600">จัดส่งสำเร็จ</p>
          </div>
        </div>
      </div>

      <!-- Orders Table -->
      <div class="bg-white rounded-lg shadow overflow-x-auto p-6">
        <div class="flex flex-wrap justify-between items-center mb-4 gap-2">
          <form action="update_order_status.php" method="post" class="flex flex-wrap items-center gap-4 w-full sm:w-auto">
            <div class="flex items-center gap-2">
              <label for="order_id" class="font-medium">Order Uid:</label>
              <input type="number" id="order_id" name="order_id" class="border rounded px-3 py-1 w-24" required>
            </div>
            <div class="flex items-center gap-2">
              <label for="order_status" class="font-medium">Status:</label>
              <select id="order_status" name="order_status" class="border rounded px-3 py-1">
                <option value="รอตรวจสอบ">รอตรวจสอบ</option>
                <option value="ผู้ส่งกำลังเตรียมจัดส่ง">ผู้ส่งกำลังเตรียมจัดส่ง</option>
                <option value="อยู่ระหว่างจัดส่ง">อยู่ระหว่างจัดส่ง</option>
                <option value="จัดส่งสำเร็จ">จัดส่งสำเร็จ</option>
                <option value="จัดเตรียมของเรียบร้อย">จัดเตรียมของเรียบร้อย</option>
                <option value="รับของที่ร้านเรียบร้อย">รับของที่ร้านเรียบร้อย</option>
              </select>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 flex items-center gap-2">
              <i class="bx bx-refresh"></i>Update
            </button>
            <div class="flex-grow"></div>
          </form>
        </div>

        <div class="overflow-x-auto">
          <table class="min-w-full text-sm divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-2 text-left">Uid</th>
                <th class="px-4 py-2 text-left">ชื่อ</th>
                <th class="px-4 py-2 text-left">รหัสออเดอร์</th>
                <th class="px-4 py-2 text-left">ราคา</th>
                <th class="px-4 py-2 text-left">จำนวนชิ้น</th>
                <th class="px-4 py-2 text-left">สถานะ</th>
                <th class="px-4 py-2 text-left">วันเวลาที่สั่ง</th>
                <th class="px-4 py-2 text-left">Check</th>
              </tr>
            </thead>
            <tbody id="orders-tbody" class="bg-white divide-y divide-gray-200">
              <!-- JS สร้างแถว -->
            </tbody>
          </table>
        </div>
      </div>
    </main>
  </div>

  <!-- SweetAlert2 -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    // Orders ข้อมูลจาก PHP
    const ORDERS = <?= json_encode($orders_json, JSON_UNESCAPED_UNICODE) ?>;
    const monthsTH = [
      'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
      'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
    ];

    // ฟังก์ชันเรนเดอร์แถวตาราง
    function renderTable(statusKey) {
      const data = ORDERS[statusKey] || [];
      const tbody = document.getElementById('orders-tbody');
      tbody.innerHTML = data.map(row => {
        // format date ไทย
        const dt = new Date(row.created_at);
        const dateTH = `${dt.getDate()} ${monthsTH[dt.getMonth()]} ${dt.getFullYear()+543}, ${dt.toLocaleTimeString('th-TH')}`;
        let cls = "bg-gray-200 text-gray-800";
        if (row.status === "รอตรวจสอบ") cls = "bg-yellow-200 text-yellow-800";
        if (row.status === "ผู้ส่งกำลังเตรียมจัดส่ง") cls = "bg-blue-200 text-blue-800";
        if (row.status === "อยู่ระหว่างจัดส่ง") cls = "bg-indigo-200 text-indigo-800";
        if (row.status === "จัดเตรียมของเรียบร้อย") cls = "bg-green-200 text-green-800";
        if (["จัดส่งสำเร็จ", "รับของที่ร้านเรียบร้อย"].includes(row.status)) cls = "bg-green-800 text-white";
        if (row.status === "ยกเลิก") cls = "bg-gray-300 text-gray-800";
        return `
        <tr>
          <td class="px-4 py-2">${row.id}</td>
          <td class="px-4 py-2">${row.fullname}</td>
          <td class="px-4 py-2">${row.order_custom_no}</td>
          <td class="px-4 py-2">${Number(row.total).toFixed(2)} THB</td>
          <td class="px-4 py-2">${row.quantt || ""}</td>
          <td class="px-4 py-2"><span class="status-chip ${cls}">${row.status}</span></td>
          <td class="px-4 py-2">${dateTH}</td>
          <td class="px-4 py-2"><a href="order_history.php?id=${encodeURIComponent(row.id)}" class="text-blue-600 hover:underline">ดู</a></td>
        </tr>
        `;
      }).join('');
    }

    // การคลิกการ์ด (เปลี่ยนตาราง)
    document.querySelectorAll('.card-order').forEach(card => {
      card.addEventListener('click', function() {
        document.querySelectorAll('.card-order').forEach(c=>c.classList.remove('card-active'));
        card.classList.add('card-active');
        const status = card.getAttribute('data-status');
        renderTable(status);
      });
    });

    // โหลดตารางแรกสุด (all)
    renderTable('all');

    // ปุ่มแสดงตารางจัดส่งสำเร็จ (Popup)
    document.getElementById('showSuccessOrders').addEventListener('click', () => {
      const data = ORDERS['success'];
      if (!data.length) {
        Swal.fire("ไม่มีข้อมูล", "ยังไม่มีรายการที่จัดส่งสำเร็จ", "info");
        return;
      }
      let html = `<table class="min-w-full text-sm divide-y divide-gray-200"><thead class="bg-gray-50"><tr>
        <th class="px-4 py-2">Uid</th>
        <th class="px-4 py-2">ชื่อ</th>
        <th class="px-4 py-2">รหัสออเดอร์</th>
        <th class="px-4 py-2">ราคา</th>
        <th class="px-4 py-2">จำนวนชิ้น</th>
        <th class="px-4 py-2">สถานะ</th>
        <th class="px-4 py-2">วันเวลาที่สั่ง</th>
      </tr></thead><tbody class="bg-white divide-y divide-gray-200">`;

      data.forEach(row => {
        const dt = new Date(row.created_at);
        const dateTH = `${dt.getDate()} ${monthsTH[dt.getMonth()]} ${dt.getFullYear()+543}, ${dt.toLocaleTimeString('th-TH')}`;
        let cls = "bg-green-800 text-white";
        html += `<tr>
          <td class="px-4 py-2">${row.id}</td>
          <td class="px-4 py-2">${row.fullname}</td>
          <td class="px-4 py-2">${row.order_custom_no}</td>
          <td class="px-4 py-2">${Number(row.total).toFixed(2)} THB</td>
          <td class="px-4 py-2">${row.quantt || ""}</td>
          <td class="px-4 py-2"><span class="status-chip ${cls}">${row.status}</span></td>
          <td class="px-4 py-2">${dateTH}</td>
        </tr>`;
      });

      html += `</tbody></table>`;

      Swal.fire({
        title: 'รายการที่จัดส่งสำเร็จ',
        html,
        width: '90%',
        showCloseButton: true,
        confirmButtonText: 'ปิด'
      });
    });
  </script>
</body>
</html>
