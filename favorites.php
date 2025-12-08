<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "ecommerce_watch_db");
$user_id = $_SESSION['user_id'];

$query = "
SELECT favorites.id AS fav_id, products.name, products.price, products.image 
FROM favorites 
JOIN products ON favorites.product_id = products.id 
WHERE favorites.user_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Favorites</title>
    <style>
        .fav-item { display:flex; gap:20px; margin:20px; border-bottom:1px solid #ccc; padding-bottom:15px; }
        img { width:120px; }
        .delete-btn { background:red; padding:6px 12px; color:white; border:none; cursor:pointer; }
    </style>
</head>
<body>

<h2>Favorite Products</h2>

<?php while($row = $result->fetch_assoc()): ?>
<div class="fav-item">
    <img src="images/<?php echo $row['image']; ?>">
    <div>
        <h3><?php echo $row['name']; ?></h3>
        <p>Price: KSH <?php echo number_format($row['price'], 2); ?></p>

        <a href="remove_favorite.php?id=<?php echo $row['fav_id']; ?>">
            <button class="delete-btn">Remove</button>
        </a>
    </div>
</div>
<?php endwhile; ?>

</body>
</html>
