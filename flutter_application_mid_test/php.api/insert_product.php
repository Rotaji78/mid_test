<?php
include 'condb.php';

header('Content-Type: application/json');

$name = $_POST['name'];
$address = $_POST['address'];
$province = $_POST['province'];
$description = $_POST['description'];

$imageName = "";

if (isset($_FILES['image'])) {

    $targetDir = "images/";   // ✅ โฟลเดอร์เก็บรูป
    $imageName = time() . "_" . basename($_FILES["image"]["name"]);
    $targetFile = $targetDir . $imageName;

    if (!move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        echo json_encode([
            "success" => true,
            "error" => "Upload image failed"
        ]);
        exit;
    }
}

try {

    $stmt = $conn->prepare("
        INSERT INTO products (name, address, description, image)
        VALUES (:name, :address, :description, :image)
    ");

    $stmt->bindParam(":name", $name);
    $stmt->bindParam(":address", $address);
     $stmt->bindParam(":province", $province);
    $stmt->bindParam(":description", $description);
    $stmt->bindParam(":image", $imageName);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}
