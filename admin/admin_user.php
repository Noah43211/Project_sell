<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../Condatabase/database_shop.php';

if (!isset($_SESSION['id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id'];

try {
    // Get current admin user data
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Get all products
    $sql = "SELECT * FROM products";
    $stmt = $conn->query($sql);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Get all users
    $sql = "SELECT * FROM users ORDER BY id DESC";
    $stmt = $conn->query($sql);
    $alluser = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Count total users
    $sqluser = "SELECT COUNT(*) as userCount FROM users";
    $stmt = $conn->query($sqluser);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $userCount = $row["userCount"];
    
    // Count regular users
    $sql = "SELECT COUNT(*) as total_users FROM users WHERE role = 'user'";
    $stmt = $conn->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalUsers = $row['total_users'];
    
    // Count admin users
    $sql = "SELECT COUNT(*) as total_admin FROM users WHERE role = 'admin'";
    $stmt = $conn->query($sql);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $totaladmin = $row['total_admin'];
    
} catch (PDOException $e) {
    echo "เกิดข้อผิดพลาดในการเชื่อมต่อฐานข้อมูล: " . $e->getMessage();
}

// Handle user registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    try {
        $firstname = trim($_POST['firstname']);
        $email = trim($_POST['email']);
        $phoneNumber = trim($_POST['phoneNumber']);
        $address = trim($_POST['address']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = $_POST['role'] ?? 'user';
        
        // Check if email already exists
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $checkEmail->execute([$email]);
        
        if ($checkEmail->rowCount() > 0) {
            $error_message = "อีเมลนี้มีในระบบแล้ว";
        } else {
            $sql = "INSERT INTO users (firstname, email, phoneNumber, address, password, role) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$firstname, $email, $phoneNumber, $address, $password, $role]);
            
            $success_message = "เพิ่มสมาชิกสำเร็จ";
            
            // Refresh page data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    } catch (PDOException $e) {
        $error_message = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}

// Handle user update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update') {
    try {
        $userid = $_POST['userid'];
        $firstname = trim($_POST['firstname']);
        $email = trim($_POST['email']);
        $phoneNumber = trim($_POST['phoneNumber']);
        $address = trim($_POST['address']);
        
        // Check if email already exists for other users
        $checkEmail = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $checkEmail->execute([$email, $userid]);
        
        if ($checkEmail->rowCount() > 0) {
            $error_message = "อีเมลนี้มีในระบบแล้ว";
        } else {
            $sql = "UPDATE users SET firstname = ?, email = ?, phoneNumber = ?, address = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$firstname, $email, $phoneNumber, $address, $userid]);
            
            $success_message = "อัปเดตข้อมูลสำเร็จ";
            
            // Refresh page data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    } catch (PDOException $e) {
        $error_message = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}

// Handle user deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    try {
        $userid = $_POST['userid'];
        
        // Don't allow deleting yourself
        if ($userid == $_SESSION['id']) {
            $error_message = "ไม่สามารถลบบัญชีของตัวเองได้";
        } else {
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$userid]);
            
            $success_message = "ลบสมาชิกสำเร็จ";
            
            // Refresh page data
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    } catch (PDOException $e) {
        $error_message = "เกิดข้อผิดพลาด: " . $e->getMessage();
    }
}

$conn = null;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://poseidon-code.github.io/supacons/dist/supacons.all.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai&display=swap" rel="stylesheet">
    <title>Admin Page</title>
    <style>
      body { font-family: 'IBM Plex Sans Thai', sans-serif; }
      th, td { white-space: nowrap; }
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
            <a href="admin_order.php" class="flex items-center px-3 py-2 rounded-lg text-gray-700 hover:bg-gray-200 mb-1">
                <i class='bx bxs-package mr-2'></i>Orders
            </a>
            <a href="admin_user.php" class="flex items-center px-3 py-2 rounded-lg bg-green-100 text-green-700 font-semibold mb-1">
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
        <main id="admin">
            <div class="mb-6">
                <h1 class="text-3xl font-bold text-gray-900">All User</h1>
            </div>

            <!-- Success/Error Messages -->
            <?php if (isset($success_message)): ?>
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error_message)): ?>
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <!-- Statistics Cards -->
            <ul class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
                <li class="bg-white rounded-lg shadow p-4 flex items-center gap-3 hover:shadow-lg transition">
                    <i class='bx bxs-user text-3xl text-blue-600'></i>
                    <div>
                        <h3 class="text-xl font-semibold"><?php echo $userCount; ?></h3>
                        <p class="text-gray-600">ผู้ใช้ทั้งหมด</p>
                    </div>
                </li>
                <li class="bg-white rounded-lg shadow p-4 flex items-center gap-3 hover:shadow-lg transition">
                    <i class='bx bxs-user-account text-3xl text-indigo-500'></i>
                    <div>
                        <h3 class="text-xl font-semibold"><?php echo $totalUsers; ?></h3>
                        <p class="text-gray-600">ลูกค้า</p>
                    </div>
                </li>
                <li class="bg-white rounded-lg shadow p-4 flex items-center gap-3 hover:shadow-lg transition">
                    <i class='bx bxs-user-voice text-3xl text-green-600'></i>
                    <div>
                        <h3 class="text-xl font-semibold"><?php echo $totaladmin; ?></h3>
                        <p class="text-gray-600">เจ้าของร้าน</p>
                    </div>
                </li>
            </ul>

            <!-- Users Table -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center mb-4 justify-between">
                    <div class="flex items-center">
                        <i class='bx bx-user text-xl mr-2'></i>
                        <h3 class="text-xl font-semibold">ผู้ใช้ในระบบ</h3>
                    </div>
                    <button id="addUserBtn" class="ml-auto px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-700 flex items-center gap-1">
                        <i class='bx bx-plus text-lg'></i>
                        เพิ่มสมาชิก
                    </button>
                </div>

                <!-- User Modal -->
                <div id="userModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50 hidden">
                    <div class="bg-white rounded-xl shadow-xl w-full max-w-md p-8 relative">
                        <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-400 hover:text-gray-900 text-xl">&times;</button>
                        <h2 id="userModalTitle" class="text-2xl font-semibold mb-4 text-center">เพิ่มสมาชิก</h2>
                        <form id="userFormHtml" method="post" onsubmit="return handleUserFormSubmit(event)">
                            <input type="hidden" name="action" id="formAction" value="register">
                            <input type="hidden" name="userid" id="userid">
                            
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm font-semibold mb-2">Username</label>
                                <input type="text" name="firstname" id="modalFirstname" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your username" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm font-semibold mb-2">Email</label>
                                <input type="email" name="email" id="modalEmail" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your email" required>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm font-semibold mb-2">Phone Number</label>
                                <input type="text" name="phoneNumber" id="modalPhone" maxlength="10" pattern="[0-9]{10}" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="กรอกเบอร์โทรศัพท์ 10 หลัก" required>
                                <span id="phoneError" class="text-red-500 text-sm"></span>
                            </div>
                            
                            <div class="mb-4">
                                <label class="block text-gray-600 text-sm font-semibold mb-2">Address</label>
                                <textarea name="address" id="modalAddress" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your address" required></textarea>
                            </div>
                            
                            <div class="mb-4" id="modalPasswordDiv">
                                <label class="block text-gray-600 text-sm font-semibold mb-2">Password</label>
                                <input type="password" name="password" id="modalPassword" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Enter your password" required>
                            </div>
                            
                            <div class="mb-4 hidden">
                                <label class="block text-gray-600 text-sm font-semibold mb-2">Role</label>
                                <input type="text" name="role" id="modalRole" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="user">
                            </div>
                            
                            <button type="submit" class="w-full bg-[#FFA500] text-white py-2 rounded-lg hover:bg-neutral-900" id="userModalSubmit">Register</button>
                        </form>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left font-semibold">ID</th>
                                <th class="px-4 py-2 text-left font-semibold">ชื่อ</th>
                                <th class="px-4 py-2 text-left font-semibold">อีเมล</th>
                                <th class="px-4 py-2 text-left font-semibold">เบอร์โทร</th>
                                <th class="px-4 py-2 text-left font-semibold">สิทธิ์</th>
                                <th class="px-4 py-2 text-left font-semibold">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php foreach ($alluser as $row) : ?>
                                <tr>
                                    <td class="px-4 py-2 text-left"><?= htmlspecialchars($row["id"]) ?></td>
                                    <td class="px-4 py-2 text-left"><?= htmlspecialchars($row["firstname"]) ?></td>
                                    <td class="px-4 py-2 text-left">
                                        <span class="inline-flex items-center">
                                            <i class='bx bx-envelope text-lg text-blue-500 mr-1'></i><?= htmlspecialchars($row["email"]) ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-left"><?= htmlspecialchars($row["phoneNumber"]) ?></td>
                                    <td class="px-4 py-2 text-left">
                                        <span class="<?= $row["role"] === 'admin' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' ?> px-2 py-1 rounded-full text-xs">
                                            <?= ($row["role"] === 'admin' ? 'เจ้าของร้าน' : 'ลูกค้า') ?>
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 flex gap-2">
                                        <button class="editUserBtn text-yellow-500 hover:bg-yellow-100 rounded-full p-1"
                                            data-user='<?= json_encode([
                                                "id"=>$row["id"],
                                                "firstname"=>$row["firstname"],
                                                "email"=>$row["email"],
                                                "phoneNumber"=>$row["phoneNumber"],
                                                "address"=>$row["address"]
                                            ]) ?>'
                                            title="แก้ไข">
                                            <i class='bx bx-edit-alt text-xl'></i>
                                        </button>
                                        <?php if ($row["id"] != $_SESSION['id']): ?>
                                        <form method="post" onsubmit="return confirm('ยืนยันการลบสมาชิกนี้?');" style="display: inline;">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="userid" value="<?= $row["id"] ?>">
                                            <button type="submit" class="text-red-500 hover:bg-red-100 rounded-full p-1" title="ลบ">
                                                <i class='bx bx-trash text-xl'></i>
                                            </button>
                                        </form>
                                        <?php else: ?>
                                        <span class="text-gray-400 p-1" title="ไม่สามารถลบตัวเองได้">
                                            <i class='bx bx-trash text-xl'></i>
                                        </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

<script>
const addUserBtn = document.getElementById('addUserBtn');
const userModal = document.getElementById('userModal');
const userModalTitle = document.getElementById('userModalTitle');
const userForm = document.getElementById('userFormHtml');
const userModalSubmit = document.getElementById('userModalSubmit');
const modalPasswordDiv = document.getElementById('modalPasswordDiv');
const formAction = document.getElementById('formAction');

function closeModal() { 
    userModal.classList.add('hidden'); 
}

// Add new user
addUserBtn.addEventListener('click', () => {
    userForm.reset();
    userModalTitle.textContent = "เพิ่มสมาชิก";
    userModalSubmit.textContent = "Register";
    modalPasswordDiv.classList.remove('hidden');
    document.getElementById('userid').value = '';
    formAction.value = 'register';
    document.getElementById('modalPassword').setAttribute('required', 'required');
    userModal.classList.remove('hidden');
});

// Edit user
document.addEventListener('DOMContentLoaded', function() {
    Array.from(document.getElementsByClassName('editUserBtn')).forEach(btn => {
        btn.addEventListener('click', function() {
            const user = JSON.parse(this.dataset.user);
            userModalTitle.textContent = "แก้ไขข้อมูลสมาชิก";
            userModalSubmit.textContent = "Update";
            modalPasswordDiv.classList.add('hidden');
            document.getElementById('userid').value = user.id;
            document.getElementById('modalFirstname').value = user.firstname;
            document.getElementById('modalEmail').value = user.email;
            document.getElementById('modalPhone').value = user.phoneNumber;
            document.getElementById('modalAddress').value = user.address;
            formAction.value = 'update';
            document.getElementById('modalPassword').removeAttribute('required');
            userModal.classList.remove('hidden');
        });
    });
});

// Close modal with Escape key
window.addEventListener('keydown', function(e) {
    if (e.key === "Escape") userModal.classList.add('hidden');
});

// Form validation and submission
function handleUserFormSubmit(event) {
    event.preventDefault();
    
    const phone = document.getElementById('modalPhone').value;
    const phoneError = document.getElementById('phoneError');
    
    // Validate phone number
    if (!/^[0-9]{10}$/.test(phone)) {
        phoneError.textContent = "กรุณากรอกเบอร์โทรศัพท์ 10 หลัก";
        return false;
    } else {
        phoneError.textContent = "";
    }
    
    // Submit form
    userForm.submit();
    return true;
}

// Make function global
window.handleUserFormSubmit = handleUserFormSubmit;
</script>
</body>
</html>