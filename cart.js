$(document).ready(function() {
    // Show alert function
    function showAlert(message, type = 'success') {
        $('#alertMessage').text(message);
        const alertModal = $('#cartAlert');
        
        if (type === 'success') {
            alertModal.find('.fa-check-circle').removeClass('text-danger').addClass('text-success');
        } else {
            alertModal.find('.fa-check-circle').removeClass('text-success').addClass('text-danger');
        }
        
        alertModal.fadeIn(300);
        
        setTimeout(() => {
            alertModal.fadeOut(300);
        }, 3000);
    }

    // Close alert
    $('.close-alert').click(function() {
        $('#cartAlert').fadeOut(300);
    });

    // Update quantity
    $('.btn-quantity').click(function() {
        const itemId = $(this).data('id');
        const input = $(`.quantity-input[data-id="${itemId}"]`);
        let quantity = parseInt(input.val());
        
        if ($(this).hasClass('plus')) {
            quantity++;
        } else if ($(this).hasClass('minus') && quantity > 1) {
            quantity--;
        }
        
        input.val(quantity);
        updateCartItem(itemId, quantity);
    });

    // Update quantity via input
    $('.quantity-input').change(function() {
        const itemId = $(this).data('id');
        let quantity = parseInt($(this).val());
        
        if (quantity < 1) {
            quantity = 1;
            $(this).val(1);
        }
        
        updateCartItem(itemId, quantity);
    });

    // Remove item from cart
    $('.btn-remove').click(function() {
        const itemId = $(this).data('id');
        const itemElement = $(this).closest('.cart-item');
        
        if (confirm('Are you sure you want to remove this item?')) {
            $.ajax({
                url: 'remove_cart.php',
                method: 'POST',
                data: { cart_id: itemId },
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        itemElement.fadeOut(300, function() {
                            $(this).remove();
                            location.reload(); // Reload to update totals
                        });
                        showAlert('Item removed from cart');
                    }
                }
            });
        }
    });

    // Clear cart
    $('#clearCart').click(function() {
        if (confirm('Are you sure you want to clear your cart?')) {
            $.ajax({
                url: 'clear_cart.php',
                method: 'POST',
                success: function(response) {
                    const result = JSON.parse(response);
                    if (result.success) {
                        $('.cart-items').html(`
                            <div class="empty-cart text-center py-5">
                                <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
                                <h3>Your cart is empty</h3>
                                <a href="products.php" class="btn btn-primary">Continue Shopping</a>
                            </div>
                        `);
                        showAlert('Cart cleared successfully');
                    }
                }
            });
        }
    });

    // Update cart item via AJAX
    function updateCartItem(itemId, quantity) {
        $.ajax({
            url: 'update_cart.php',
            method: 'POST',
            data: {
                cart_id: itemId,
                quantity: quantity
            },
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    location.reload(); // Reload to update totals
                }
            }
        });
    }

    // Apply coupon
    $('.coupon-section button').click(function() {
        const couponCode = $(this).siblings('input').val();
        if (couponCode.trim() === '') {
            showAlert('Please enter a coupon code', 'error');
            return;
        }
        
        $.ajax({
            url: 'apply_coupon.php',
            method: 'POST',
            data: { coupon_code: couponCode },
            success: function(response) {
                const result = JSON.parse(response);
                if (result.success) {
                    showAlert('Coupon applied successfully!');
                    location.reload();
                } else {
                    showAlert(result.message, 'error');
                }
            }
        });
    });

    // Checkout button
    $('#checkoutBtn').click(function() {
        window.location.href = 'checkout.php';
    });

    // Newsletter subscription
    $('.newsletter button').click(function() {
        const email = $(this).siblings('input').val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (!emailRegex.test(email)) {
            showAlert('Please enter a valid email address', 'error');
            return;
        }
        
        showAlert('Thank you for subscribing!');
        $(this).siblings('input').val('');
    });
});