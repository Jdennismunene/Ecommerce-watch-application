<?php
include("auth.php");

$conn = new mysqli("localhost","root","","ecommerce_watch_db");
$user_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    echo "Product ID is missing!";
    exit;
}

$product_id = (int)$_GET['id'];

$check = $conn->prepare("SELECT id FROM products WHERE id=?");
$check->bind_param("i", $product_id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    echo "Product does not exist!";
    exit;
}

$stmt = $conn->prepare("INSERT INTO favorites (user_id, product_id) VALUES (?, ?)");
$stmt->bind_param("ii", $user_id, $product_id);

if ($stmt->execute()) {
    echo "<script>alert('Product added to favorites!'); window.location.href='favorites.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
