<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // ตรวจสอบข้อมูลที่จำเป็น
    if (
        isset($_POST['product_ids'], $_POST['quantities'], $_POST['product_names'], 
              $_POST['product_images'], $_POST['product_prices'], $_POST['user_id'])
        && is_array($_POST['product_ids'])
        && is_array($_POST['quantities'])
    ) {
        // จัดรูปแบบข้อมูลให้อยู่ในรูปแบบที่เหมาะสม
        $product_ids = array_map('intval', $_POST['product_ids']);
        $quantities = array_map('intval', $_POST['quantities']);
        $product_names = $_POST['product_names'];
        $product_images = $_POST['product_images'];
        $product_prices = array_map('floatval', $_POST['product_prices']);
        $user_id = intval($_POST['user_id']);

        // ตรวจสอบจำนวนรายการให้ตรงกัน
        if (
            count($product_ids) === count($quantities) &&
            count($product_ids) === count($product_names) &&
            count($product_ids) === count($product_images) &&
            count($product_ids) === count($product_prices)
        ) {
            // เก็บข้อมูลลง session เพื่อใช้ใน checkout.php
            $_SESSION['order_data'] = [
                'product_ids' => $product_ids,
                'quantities' => $quantities,
                'product_names' => $product_names,
                'product_images' => $product_images,
                'product_prices' => $product_prices,
                'user_id' => $user_id
            ];

            header('Location: checkout.php');
            exit();
        } else {
            echo "ข้อมูลสินค้าไม่ตรงกัน โปรดลองใหม่อีกครั้ง";
        }
    } else {
        echo "ข้อมูลไม่ครบ กรุณาตรวจสอบแบบฟอร์ม";
    }
}
