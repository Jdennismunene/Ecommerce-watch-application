<?php
session_start();
$loggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- your products HTML here -->
<section id="products">
    <!-- Product cards -->
</section>

<!-- Toast container -->
<div id="toast" class="toast"></div>

<!-- Add this code HERE (inside products.php only) -->
<script>
function showToast(message) {
    const toast = document.getElementById("toast");
    toast.innerText = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 3000);
}

let isLoggedIn = <?= $loggedIn ? 'true' : 'false' ?>;

// When user clicks cart icon
function handleCartClick() {
    if (!isLoggedIn) {
        showToast("Please login to add items to your cart.");
        return;
    }
    window.location.href = "cart.php";
}

// When user clicks favorite icon
function handleFavClick() {
    if (!isLoggedIn) {
        showToast("Please login to add items to favorites.");
        return;
    }
    window.location.href = "favorites.php";
}
</script>

<script src="products.js"></script>

</body>
</html>
