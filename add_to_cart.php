<?php
session_start();
require 'db.php';
require 'auth.php';
 // ensure user is logged in

$id = $_GET['id'];
$productQuery = mysqli_query($conn,"SELECT * FROM products WHERE id=$id");
$product = mysqli_fetch_assoc($productQuery);

if(!$product) { header("Location: index.php"); exit; }

if(isset($_SESSION['cart'][$id])){
    $_SESSION['cart'][$id]['qty'] += 1;
} else {
    $_SESSION['cart'][$id] = [
        'name'=>$product['name'],
        'price'=>$product['price'],
        'image'=>$product['image'],
        'qty'=>1
    ];
}

header("Location: cart.php");
exit;
?>
