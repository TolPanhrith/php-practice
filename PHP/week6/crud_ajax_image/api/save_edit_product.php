<?php
header("Content-Type: application/json");
require __DIR__ . '/../config/db.php';

$id          = trim($_POST['id'] ?? '');
$name        = trim($_POST['name'] ?? '');
$price       = trim($_POST['price'] ?? '');
$stock       = trim($_POST['stock'] ?? '0');
$description = trim($_POST['description'] ?? '');
$hasImage    = !empty($_FILES['image']['name']);

if ($name === '' || $price === '' || (!$id && !$hasImage)) {
    http_response_code(422);
    echo json_encode(["success" => false, "message" => "Name, price and image are required"]);
    exit;
}

$image = null;
if ($hasImage) {
    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $ext        = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
    $image      = uniqid('product_') . '.' . $ext;
    $isUploaded = move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $image);

    if (!$isUploaded) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Failed to upload image"
        ]);
        exit;
    }
}

try {
    if ($id) {
        if ($image) {
            $old = $pdo->prepare("SELECT image FROM products WHERE id = ?");
            $old->execute([$id]);
            $old = $old->fetchColumn();
            if ($old && file_exists(__DIR__ . '/../uploads/' . $old)) unlink(__DIR__ . '/../uploads/' . $old);

            $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, stock=?, description=?, image=? WHERE id=?");
            $stmt->execute([$name, $price, $stock, $description, $image, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, stock=?, description=? WHERE id=?");
            $stmt->execute([$name, $price, $stock, $description, $id]);
        }

        echo json_encode(["success" => true, "message" => "Product updated successfully"]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, price, stock, description, image) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $stock, $description, $image]);
        echo json_encode(["success" => true, "message" => "Product created successfully"]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database error: " . $e->getMessage()]);
}