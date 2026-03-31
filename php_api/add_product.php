<?php

include 'condb.php';

// รับค่า JSON จาก client
$data = json_decode(file_get_contents("php://input"), true);

// ตรวจสอบ JSON
if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "รูปแบบ JSON ไม่ถูกต้อง"
    ]);
    exit;
}

// รับค่าจาก client
$name = $data['name'] ?? '';
$price = $data['price'] ?? '';
$description = $data['description'] ?? '';
$num = $data['num'] ?? '';

try {
    // เพิ่มข้อมูลสินค้า
    $sql = "INSERT INTO products (name, price, description, num)
            VALUES (:name, :price, :description, :num)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":price", $price);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":num", $num);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "เพิ่มสินค้าเรียบร้อย"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "ไม่สามารถเพิ่มสินค้าได้"
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>