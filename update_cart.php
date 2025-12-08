<?php
session_start();
require_once 'config/database.php';

$cart_id = $_POST['cart_id'];
$quantity = $_POST['quantity'];

$stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
$stmt->execute([$quantity, $cart_id]);

echo json_encode(['success' => true]);
?>