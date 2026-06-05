<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../Condatabase/database_shop.php';

// Handle product addition
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name        = $_POST["name"];
    $description = $_POST["description"];
    $price       = $_POST["price"];
    $category    = $_POST["category"];
    $stock       = $_POST["stock"];
    $stock_date  = $_POST["stock_date"];
    $expire_date = $_POST["expire_date"];

    // Image upload
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] === UPLOAD_ERR_OK) {
        $upload_dir  = "../uploadimg/";
        $foldername  = "uploadimg/";
        $file_name   = basename($_FILES["image"]["name"]);
        $target_file = $upload_dir . $file_name;
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
            $image = $foldername . $file_name;
        } else {
            echo "<div class='max-w-4xl mx-auto mt-10 p-6 bg-red-100 text-red-700 rounded'>Upload failed.</div>";
            exit();
        }
    } else {
        echo "<div class='max-w-4xl mx-auto mt-10 p-6 bg-red-100 text-red-700 rounded'>No file uploaded.</div>";
        exit();
    }

    // Insert into database
    try {
        $sql = "INSERT INTO products 
                (name, description, price, image, stock, category, stock_date, expire_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            $name, $description, $price,
            $image, $stock, $category,
            $stock_date, $expire_date
        ]);
        $_SESSION['product_added'] = true;
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (PDOException $e) {
        echo "<div class='max-w-4xl mx-auto mt-10 p-6 bg-red-100 text-red-700 rounded'>Error: " .
             htmlspecialchars($e->getMessage()) .
             "</div>";
    }
}

// Fetch categories
try {
    $stmt = $conn->query("SELECT * FROM category ORDER BY category_name ASC");
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='max-w-4xl mx-auto mt-10 p-6 bg-red-100 text-red-700 rounded'>Error: " .
         htmlspecialchars($e->getMessage()) .
         "</div>";
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>เพิ่มสินค้า | NK Pets Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai&display=swap" rel="stylesheet">
    <style>
      body { font-family: 'IBM Plex Sans Thai', sans-serif; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

<?php if (isset($_SESSION['product_added']) && $_SESSION['product_added']): ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'เพิ่มสินค้าเรียบร้อย',
    text: 'สินค้าถูกเพิ่มเข้าระบบแล้ว!',
    confirmButtonColor: '#2563eb'
  }).then(() => {
    window.location.href = 'admin_product.php';
  });
</script>
<?php unset($_SESSION['product_added']); endif; ?>

<div class="max-w-4xl mx-auto mt-10 p-6 bg-white rounded-lg shadow">
  <div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-semibold text-gray-800">เพิ่มสินค้า</h1>
    <a href="admin_product.php"
       class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700 transition">
      ย้อนกลับ
    </a>
  </div>
  <form method="post" enctype="multipart/form-data" class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
      <div>
        <label for="name" class="block text-gray-700">ชื่อสินค้า</label>
        <input type="text" id="name" name="name" required
               class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>
      <div>
        <label for="price" class="block text-gray-700">ราคา (THB)</label>
        <input type="number" step="0.01" id="price" name="price" required
               class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-green-500">
      </div>
      <div>
        <label for="stock" class="block text-gray-700">จำนวนในสต๊อก</label>
        <input type="number" id="stock" name="stock" required
               class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-yellow-500">
      </div>
      <div>
        <label for="stock_date" class="block text-gray-700">วันที่นำเข้า</label>
        <input type="date" id="stock_date" name="stock_date" required
               class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label for="expire_date" class="block text-gray-700">วันหมดอายุสินค้า</label>
        <input type="date" id="expire_date" name="expire_date" required
               class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-red-500">
      </div>
      <div>
        <label for="category" class="block text-gray-700">หมวดหมู่</label>
        <select id="category" name="category" required
                class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-purple-500">
          <?php foreach($categories as $row): ?>
            <option value="<?= htmlspecialchars($row['category_name']) ?>">
              <?= htmlspecialchars($row['category_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div>
      <label for="description" class="block text-gray-700">รายละเอียดสินค้า</label>
      <textarea id="description" name="description" rows="4"
                class="mt-1 w-full px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
    </div>

    <div>
      <label for="image" class="block text-gray-700">รูปภาพสินค้า</label>
      <input type="file" id="image" name="image" accept="image/*" required
             onchange="previewImage(event)"
             class="mt-1 w-full text-gray-700">
      <img id="image-preview" src="#" alt="Preview" class="mt-4 w-48 h-auto hidden rounded border">
    </div>

    <div class="flex justify-end">
      <button type="submit"
              class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
        เพิ่มสินค้า
      </button>
    </div>
  </form>
</div>

<script>
function previewImage(event) {
  const reader = new FileReader();
  reader.onload = e => {
    const img = document.getElementById('image-preview');
    img.src = e.target.result;
    img.classList.remove('hidden');
  };
  reader.readAsDataURL(event.target.files[0]);
}
</script>
</body>
</html>
