<?php
include '../Condatabase/database_shop.php';

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name         = $_POST["name"];
    $description  = $_POST["description"];
    $price        = $_POST["price"];
    $stock        = $_POST['stock'];
    $stock_date   = $_POST['stock_date'];
    $expire_date  = $_POST['expire_date'];
    $image        = $_POST['current_image']; // เก็บข้อมูลภาพที่มีอยู่เดิม

    // ตรวจสอบไฟล์อัปโหลดใหม่
    if (isset($_FILES["image"]) && $_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        $allowed_extensions = ['jpg','jpeg','png','gif'];
        $upload_dir  = "../uploadimg/";
        $foldername  = "uploadimg/";
        $file_name   = basename($_FILES["image"]["name"]);
        $upload_file = $upload_dir . $file_name;
        $ext         = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_extensions)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $upload_file)) {
                $image = $foldername . $file_name;
            } else {
                echo "<div class='max-w-4xl mx-auto p-6 bg-red-100 text-red-700 rounded-lg mt-10'>Upload failed.</div>";
                exit();
            }
        } else {
            echo "<div class='max-w-4xl mx-auto p-6 bg-red-100 text-red-700 rounded-lg mt-10'>ไม่อนุญาตให้อัปโหลดไฟล์นามสกุลนี้.</div>";
            exit();
        }
    }

    try {
        $sql = "UPDATE products 
                   SET name        = :name,
                       description = :description,
                       stock       = :stock,
                       stock_date  = :stock_date,
                       expire_date = :expire_date,
                       image       = :image,
                       price       = :price
                 WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':name',        $name,        PDO::PARAM_STR);
        $stmt->bindParam(':description', $description, PDO::PARAM_STR);
        $stmt->bindParam(':stock',       $stock,       PDO::PARAM_INT);
        $stmt->bindParam(':stock_date',  $stock_date,  PDO::PARAM_STR);
        $stmt->bindParam(':expire_date', $expire_date, PDO::PARAM_STR);
        $stmt->bindParam(':image',       $image,       PDO::PARAM_STR);
        $stmt->bindParam(':price',       $price,       PDO::PARAM_STR);
        $stmt->bindParam(':id',          $id,          PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: admin_product.php");
            exit();
        } else {
            echo "<div class='max-w-4xl mx-auto p-6 bg-red-100 text-red-700 rounded-lg mt-10'>Error updating product.</div>";
        }
    } catch (PDOException $e) {
        echo "<div class='max-w-4xl mx-auto p-6 bg-red-100 text-red-700 rounded-lg mt-10'>Error: {$e->getMessage()}</div>";
    }
}

try {
    $sql  = "SELECT * FROM products WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "<div class='max-w-4xl mx-auto p-6 bg-red-100 text-red-700 rounded-lg mt-10'>Product not found.</div>";
        exit();
    }
} catch (PDOException $e) {
    echo "<div class='max-w-4xl mx-auto p-6 bg-red-100 text-red-700 rounded-lg mt-10'>Error: {$e->getMessage()}</div>";
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>แก้ไขสินค้า | NK Pets Shop</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'IBM Plex Sans Thai', sans-serif; }
  </style>
</head>
<body class="bg-gray-100 min-h-screen">

  <div class="max-w-4xl mx-auto p-6 bg-white shadow-md rounded-lg mt-10">
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-3xl font-semibold text-gray-800">แก้ไขสินค้า</h1>
      <a href="admin_product.php"
         class="px-4 py-2 border-2 border-red-500 text-red-500 rounded-md hover:bg-red-100 transition">
        ย้อนกลับ
      </a>
    </div>
    <form method="post" enctype="multipart/form-data" class="space-y-6">
      <!-- เก็บรูปภาพเดิม -->
      <input type="hidden" name="current_image" value="<?= htmlspecialchars($product['image']); ?>">

      <div>
        <label for="name" class="block text-sm font-medium text-gray-700">ชื่อสินค้า</label>
        <input type="text" id="name" name="name" required
               value="<?= htmlspecialchars($product['name']); ?>"
               class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
      </div>

      <div>
        <label for="description" class="block text-sm font-medium text-gray-700">รายละเอียดสินค้า</label>
        <textarea id="description" name="description"
                  class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                  rows="4"><?= htmlspecialchars($product['description']); ?></textarea>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label for="stock" class="block text-sm font-medium text-gray-700">สต๊อก</label>
          <input type="number" id="stock" name="stock" required
                 value="<?= htmlspecialchars($product['stock']); ?>"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
        <div>
          <label for="stock_date" class="block text-sm font-medium text-gray-700">วันที่นำเข้า</label>
          <input type="date" id="stock_date" name="stock_date" required
                 value="<?= htmlspecialchars($product['stock_date']); ?>"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div>
          <label for="expire_date" class="block text-sm font-medium text-gray-700">วันหมดอายุ</label>
          <input type="date" id="expire_date" name="expire_date" required
                 value="<?= htmlspecialchars($product['expire_date']); ?>"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
        </div>
        <div>
          <label for="price" class="block text-sm font-medium text-gray-700">ราคา (THB)</label>
          <input type="number" step="0.01" id="price" name="price" required
                 value="<?= htmlspecialchars($product['price']); ?>"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500">
        </div>
      </div>

      <div>
        <label for="image" class="block text-sm font-medium text-gray-700">รูปสินค้า</label>
        <input type="file" id="image" name="image" accept="image/*"
               onchange="previewImage(event)"
               class="mt-1 block w-full text-gray-700">
        <img id="image-preview"
             src="../<?= htmlspecialchars($product['image']); ?>"
             alt="Image Preview"
             class="mt-4 w-48 h-auto rounded-md border">
      </div>

      <div class="flex justify-end">
        <button type="submit"
                class="px-6 py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
          อัปเดตสินค้า
        </button>
      </div>
    </form>
  </div>

  <script>
    function previewImage(event) {
      const reader = new FileReader();
      reader.onload = e => {
        document.getElementById('image-preview').src = e.target.result;
      };
      reader.readAsDataURL(event.target.files[0]);
    }
  </script>
</body>
</html>
