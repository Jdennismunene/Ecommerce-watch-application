<?php
session_start();
require_once 'db.php'; // Your database connection

// Handle add to cart via AJAX
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $user_id = $_SESSION['user_id'] ?? 0; // Assuming user is logged in
    
    // Check if product already in cart
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $product_id]);
    
    if ($stmt->rowCount() > 0) {
        // Update quantity
        $stmt = $pdo->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        // Insert new item
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, 1)");
        $stmt->execute([$user_id, $product_id]);
    }
    
    echo json_encode(['success' => true, 'message' => 'Product added to cart!']);
    exit;
}

// Get cart items
$user_id = $_SESSION['user_id'] ?? 0;
$stmt = $pdo->prepare("
    SELECT c.*, p.name, p.price, p.image 
    FROM cart c 
    JOIN products p ON c.product_id = p.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$cart_items = $stmt->fetchAll();

// Calculate totals
$subtotal = 0;
foreach ($cart_items as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$shipping = 50.00; // Example shipping
$total = $subtotal + $shipping;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/cart.css">
</head>
<body>
    <!-- Alert Modal -->
    <div class="alert-modal" id="cartAlert">
        <div class="alert-content">
            <i class="fas fa-check-circle text-success"></i>
            <span id="alertMessage">Product added to cart successfully!</span>
            <button class="close-alert">&times;</button>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8 col-md-7 p-4">
                <h2 class="mb-4"><i class="fas fa-shopping-cart"></i> Shopping Cart</h2>
                
                <?php if (empty($cart_items)): ?>
                    <div class="empty-cart text-center py-5">
                        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                        <h3>Your cart is empty</h3>
                        <p>Add some products to get started!</p>
                        <a href="index.html" class="btn btn-primary">Continue Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="cart-items">
                        <div class="cart-header d-none d-md-flex">
                            <div class="col-md-5">Product</div>
                            <div class="col-md-2">Price</div>
                            <div class="col-md-3">Quantity</div>
                            <div class="col-md-2">Subtotal</div>
                        </div>
                        
                        <?php foreach ($cart_items as $item): ?>
                        <div class="cart-item">
                            <div class="row align-items-center">
                                <div class="col-md-5">
                                    <div class="d-flex align-items-center">
                                        <img src="images/<?php echo $item['image'] ?: 'placeholder.jpg'; ?>" 
                                             alt="<?php echo $item['name']; ?>" 
                                             class="product-image">
                                        <div class="ms-3">
                                            <h5 class="mb-1"><?php echo $item['name']; ?></h5>
                                            <button class="btn btn-link text-danger btn-remove" 
                                                    data-id="<?php echo $item['id']; ?>">
                                                <i class="fas fa-trash"></i> Remove
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="price">$<?php echo number_format($item['price'], 2); ?></div>
                                </div>
                                <div class="col-md-3">
                                    <div class="quantity-selector">
                                        <button class="btn btn-quantity minus" data-id="<?php echo $item['id']; ?>">-</button>
                                        <input type="number" class="quantity-input" 
                                               value="<?php echo $item['quantity']; ?>" 
                                               min="1" data-id="<?php echo $item['id']; ?>">
                                        <button class="btn btn-quantity plus" data-id="<?php echo $item['id']; ?>">+</button>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="subtotal">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-actions mt-4">
                        <a href="products.php" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <button class="btn btn-danger" id="clearCart">
                            <i class="fas fa-trash"></i> Clear Cart
                        </button>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Order Summary Sidebar -->
            <div class="col-lg-4 col-md-5 bg-light p-4">
                <div class="order-summary">
                    <h3 class="mb-4">Order Summary</h3>
                    
                    <div class="summary-item d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span>$<?php echo number_format($subtotal, 2); ?></span>
                    </div>
                    
                    <div class="summary-item d-flex justify-content-between mb-2">
                        <span>Discount</span>
                        <span class="text-success">-$0.00</span>
                    </div>
                    
                    <div class="summary-item d-flex justify-content-between mb-2">
                        <span>Shipping</span>
                        <span>$<?php echo number_format($shipping, 2); ?></span>
                    </div>
                    
                    <hr>
                    
                    <div class="summary-item d-flex justify-content-between mb-4">
                        <strong>Total</strong>
                        <strong>$<?php echo number_format($total, 2); ?></strong>
                    </div>
                    
                    <div class="coupon-section mb-4">
                        <div class="input-group">
                            <input type="text" class="form-control" placeholder="Coupon Code">
                            <button class="btn btn-outline-secondary" type="button">Apply</button>
                        </div>
                    </div>
                    
                    <button class="btn btn-primary btn-lg w-100 mb-3" id="checkoutBtn">
                        Proceed To Checkout <i class="fas fa-arrow-right"></i>
                    </button>
                    
                    <div class="payment-methods text-center">
                        <i class="fab fa-cc-visa fa-2x mx-2 text-primary"></i>
                        <i class="fab fa-cc-mastercard fa-2x mx-2 text-danger"></i>
                        <i class="fab fa-cc-paypal fa-2x mx-2 text-info"></i>
                        <i class="fab fa-cc-apple-pay fa-2x mx-2"></i>
                    </div>
                </div>
                
                <!-- Newsletter Section -->
                <div class="newsletter mt-5">
                    <h5 class="mb-3">NEWSLETTER</h5>
                    <p class="text-muted small mb-3">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="Your email">
                        <button class="btn btn-dark">Subscribe</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>