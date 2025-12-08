<?php
session_start();
require_once 'config/database.php';

$user_id = $_SESSION['user_id'] ?? 0;

$stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);

echo json_encode(['success' => true]);
?>