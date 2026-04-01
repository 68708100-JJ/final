<?php

include 'condb.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "status" => "error",
        "message" => "รูปแบบ JSON ไม่ถูกต้อง"
    ]);
    exit;
}

if (
    empty($data['name']) ||
    empty($data['description']) ||
    empty($data['price']) ||
    empty($data['num'])
) {
    echo json_encode([
        "status" => "error",
        "message" => "กรุณากรอกข้อมูลให้ครบ"
    ]);
    exit;
}

try {
    //ตราวจสอบ id
    $check = $conn->prepare("SELECT 1 FROM products WHERE id = :id LIMIT 1");
    $check->bindParam(':id',$data['id']);
    $check->execute();
    
    if ($check->fetch()){
        echo json_encode([
            "status" => "error",
            "message" => "รหัสสินค้ามีอยู่แล้ว"
        ]);
        exit;
    }
    $sql = "INSERT INTO products (name, description, price, num) 
    VALUES (:name, :description, :price, :num)";

    $stmt = $conn->prepare($sql);

    $stmt->bindParam(":name", $data['name']);
    $stmt->bindParam(":description", $data['description']);
    $stmt->bindParam(":price", $data['price']);
    $stmt->bindParam(":num", $data['num']);

    if ($stmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "เพิ่มข้อมูลเรียบร้อย"
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "ไม่สามารถเพิ่มข้อมูลได้"
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

?>