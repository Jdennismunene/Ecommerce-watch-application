<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost","root","","ecommerce_watch_db");
$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM favorites WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: favorites.php");
?>