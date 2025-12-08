<?php
$category = $_GET['type']; // normal, men, women, children

$conn = mysqli_connect("localhost", "root", "", "ecommerce_watch_db");

$sql = "SELECT * FROM shop_watches WHERE category = '$category'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo ucfirst($category); ?> Watches</title>
    <link rel="stylesheet" href="shop_category.css">
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <link href='https://cdn.boxicons.com/fonts/brands/boxicons-brands.min.css' rel='stylesheet'>
</head>
<body>

<div class="header">
    <h1 class="title"><?php echo ucfirst($category); ?> Watches</h1>
    <p>Welcome to the <?php echo ucfirst($category); ?> watches page, where we showcase their watches.</p>
    <div class="header-icons">
        <i class='bx  bx-moon-star' id="toggle-btn" style='color:#121111'></i> 
    </div>
</div>

<div class="product-grid">
<?php while($row = mysqli_fetch_assoc($result)) { ?>
    <div class="product">
            <div class="product-card">
                <img src="images/<?php echo $row['image']; ?>">
                <div class="card">
                    <a href=""><i class='bx  bx-heart' style='color:#121111'></i></a>
                    <a href=""><i class='bx  bx-shopping-bag' style='color:#121111'></i> </a>
                </div>
            </div>
            <h2><?php echo $row['name']; ?></h2>
            <h3><?php echo $row['price']; ?> KES</h3>
            <p><?php echo $row['description']; ?></p>
    </div>
<?php } ?>
</div>

</body>
<script src="shop_category.js"></script>
</html>
