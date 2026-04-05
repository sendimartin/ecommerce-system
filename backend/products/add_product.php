<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    echo "Access denied";
    exit;
}

$seller_id = $_SESSION['user_id'];

$name = isset($_POST['name']) ? $conn->real_escape_string($_POST['name']) : '';
$description = isset($_POST['description']) ? $conn->real_escape_string($_POST['description']) : '';
$price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$stock = isset($_POST['stock']) ? intval($_POST['stock']) : 0;
$image = '';

// Handle file upload
if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
    $fileType = mime_content_type($_FILES['image']['tmp_name']);

    if (!in_array($fileType, $allowedTypes)) {
        echo "Invalid image type. Only JPG, PNG, and GIF are allowed.";
        exit;
    }

    $uploadDir = realpath(__DIR__ . '/../../frontend/images');
    if (!$uploadDir) {
        $uploadDir = __DIR__ . '/../../frontend/images';
        if (!mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
            echo "Unable to create image upload directory.";
            exit;
        }
        $uploadDir = realpath($uploadDir);
    }

    $extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $imageName = uniqid('product_', true) . '.' . $extension;
    $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $imageName;

    if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
        echo "Failed to upload image.";
        exit;
    }

    $image = $conn->real_escape_string($imageName);
}

$sql = "INSERT INTO products (name, description, price, stock, image, seller_id, status)
        VALUES ('$name', '$description', '$price', '$stock', '$image', '$seller_id', 'pending')";

$conn->query($sql);

echo "Product submitted for approval";
?>