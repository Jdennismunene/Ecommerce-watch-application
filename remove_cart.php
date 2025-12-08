<?php
session_start();
require_once 'config/database.php';

$cart_id = $_POST['cart_id'];

$stmt = $pdo->prepare("DELETE FROM cart WHERE id = ?");
$stmt->execute([$cart_id]);

echo json_encode(['success' => true]);
?>