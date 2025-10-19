<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Cart.php';

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$cart = new Cart();
$user_id = $_SESSION['user_id'];

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $response = ['success' => false, 'message' => ''];
    
    // Add to cart
    if (isset($_POST['action']) && $_POST['action'] == 'add') {
        $product_id = $_POST['product_id'];
        $quantity = max(1, intval($_POST['quantity']));
        
        if ($cart->addToCart($user_id, $product_id, $quantity)) {
            $response = ['success' => true, 'message' => 'Product added to cart'];
        } else {
            $response = ['success' => false, 'message' => 'Failed to add product to cart'];
        }
        
        // If it's an AJAX request, return JSON response
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode($response);
            exit;
        }
    }
    
    // Update quantity
    if (isset($_POST['update_quantity'])) {
        $product_id = $_POST['product_id'];
        $quantity = max(1, intval($_POST['quantity']));
        if ($cart->updateQuantity($user_id, $product_id, $quantity)) {
            $success_message = 'Cart updated successfully!';
        } else {
            $error_message = 'Failed to update cart.';
        }
    } elseif (isset($_POST['remove_item'])) {
        $product_id = $_POST['product_id'];
        if ($cart->removeFromCart($user_id, $product_id)) {
            $success_message = 'Item removed from cart!';
        } else {
            $error_message = 'Failed to remove item.';
        }
    } elseif (isset($_POST['clear_cart'])) {
        if ($cart->clearCart($user_id)) {
            $success_message = 'Cart cleared successfully!';
        } else {
            $error_message = 'Failed to clear cart.';
        }
    }
}

// Get cart items
$cart_items = $cart->getUserCart($user_id);
$cart_total = $cart->getCartTotal($user_id);

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Sports Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }
        .cart-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            border: none;
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .cart-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.5rem;
        }
        .card-body {
            padding: 1.5rem;
        }
        .product-image {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .product-image:hover {
            transform: scale(1.05);
        }
        .btn-custom {
            background: linear-gradient(45deg, #4776E6, #8E54E9);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(71, 118, 230, 0.3);
            color: white;
            background: linear-gradient(45deg, #4776E6, #8E54E9);
        }
        .quantity-input {
            width: 80px;
            text-align: center;
            border-radius: 25px;
            border: 2px solid #e1e5eb;
            padding: 8px 15px;
            font-weight: 600;
            color: #444;
            transition: all 0.3s ease;
        }
        .quantity-input:focus {
            border-color: #4776E6;
            box-shadow: 0 0 0 3px rgba(71, 118, 230, 0.1);
        }
        .btn-outline-primary {
            border-radius: 20px;
            padding: 8px 15px;
            border-color: #4776E6;
            color: #4776E6;
            transition: all 0.3s ease;
        }
        .btn-outline-primary:hover {
            background: #4776E6;
            border-color: #4776E6;
            transform: translateY(-2px);
        }
        .btn-outline-danger {
            border-radius: 20px;
            padding: 8px 15px;
            transition: all 0.3s ease;
        }
        .btn-outline-danger:hover {
            transform: translateY(-2px);
        }
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .item-details {
            transition: all 0.3s ease;
            padding: 1rem;
            border-radius: 15px;
        }
        .item-details:hover {
            background: #f8f9fa;
        }
        .total-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: #4776E6;
        }
        .empty-cart-icon {
            font-size: 5rem;
            background: linear-gradient(45deg, #4776E6, #8E54E9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1.5rem;
        }
        .continue-shopping {
            color: #4776E6;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .continue-shopping:hover {
            color: #8E54E9;
        }
        .badge {
            padding: 0.5em 1em;
            border-radius: 20px;
            font-weight: 600;
        }
        /* Animated elements */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .cart-item {
            animation: fadeInUp 0.5s ease forwards;
        }
        .navbar {
            background: linear-gradient(45deg, #4776E6, #8E54E9) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .navbar-nav .nav-link {
            font-weight: 500;
            padding: 0.8rem 1.2rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .navbar-nav .nav-link:hover {
            background: rgba(255,255,255,0.1);
        }
        .navbar-nav .nav-link.active {
            background: rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-dumbbell me-2"></i>Sports Store
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="explore.php">
                            <i class="fas fa-shopping-bag me-1"></i>Shop
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="cart.php">
                            <i class="fas fa-shopping-cart me-1"></i>Cart
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="?logout=1">
                            <i class="fas fa-sign-out-alt me-1"></i>Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Shopping Cart</h4>
                        <?php if (!empty($cart_items)): ?>
                        <form method="POST" action="" class="d-inline">
                            <button type="submit" name="clear_cart" class="btn btn-outline-danger btn-sm" 
                                    onclick="return confirm('Are you sure you want to clear your cart?')">
                                <i class="fas fa-trash me-1"></i>Clear Cart
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                    <div class="card-body">
                        <?php if (isset($success_message)): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i><?php echo $success_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($error_message)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <?php if (empty($cart_items)): ?>
                            <div class="text-center py-5">
                                <i class="fas fa-shopping-cart empty-cart-icon"></i>
                                <h4 class="fw-bold mb-3">Your Cart is Empty</h4>
                                <p class="text-muted mb-4">Looks like you haven't added anything to your cart yet</p>
                                <a href="explore.php" class="btn btn-custom btn-lg">
                                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                                </a>
                                <div class="mt-4">
                                    <a href="explore.php" class="continue-shopping">
                                        <i class="fas fa-arrow-left me-2"></i>Browse Products
                                    </a>
                                </div>
                            </div>
                        <?php else: ?>
                            <?php foreach ($cart_items as $item): ?>
                            <div class="cart-item item-details d-flex align-items-center mb-4">
                                <img src="<?php echo htmlspecialchars($item['image_url'] ?: 'images/default-product.jpg'); ?>" 
                                     alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                     class="product-image me-4">
                                <div class="flex-grow-1">
                                    <h5 class="mb-2 fw-bold"><?php echo htmlspecialchars($item['name']); ?></h5>
                                    <p class="text-muted mb-1">Unit Price: <span class="fw-semibold text-primary">₹<?php echo number_format($item['price'], 2); ?></span></p>
                                    <p class="text-muted mb-0">Subtotal: <span class="fw-semibold text-primary">₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></span></p>
                                </div>
                                <div class="d-flex flex-column align-items-end ms-4">
                                    <form method="POST" action="" class="d-flex align-items-center mb-2">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <div class="input-group">
                                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                   min="1" max="<?php echo $item['stock_quantity']; ?>" 
                                                   class="form-control quantity-input">
                                            <button type="submit" name="update_quantity" class="btn btn-outline-primary">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </form>
                                    <form method="POST" action="" class="mt-2">
                                        <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                        <button type="submit" name="remove_item" class="btn btn-outline-danger"
                                                onclick="return confirm('Remove this item from cart?')">
                                            <i class="fas fa-trash me-1"></i>Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="cart-card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="p-3 bg-light rounded-4 mb-3">
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Subtotal</span>
                                <span class="fw-semibold">₹<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Shipping</span>
                                <span class="badge bg-success">Free</span>
                            </div>
                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h6 mb-0">Total</span>
                                <span class="total-amount">₹<?php echo number_format($cart_total, 2); ?></span>
                            </div>
                        </div>
                        
                        <?php if (!empty($cart_items)): ?>
                        <a href="payment.php" class="btn btn-custom w-100 mb-3" style="height: 50px;">
                            <i class="fas fa-lock me-2"></i>Proceed to Payment
                        </a>
                        <?php endif; ?>
                        
                        <a href="explore.php" class="btn btn-outline-secondary w-100" style="height: 50px;">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                        
                        <?php if (!empty($cart_items)): ?>
                        <div class="text-center mt-4">
                            <div class="d-flex align-items-center justify-content-center text-muted">
                                <i class="fas fa-shield-alt me-2"></i>
                                <small>Secure Payments</small>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>