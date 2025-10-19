<?php
session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/classes/User.php';
require_once __DIR__ . '/classes/Order.php';

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user = new User();
$order = new Order();

// Get user data and orders
$user_data = $user->getUserById($_SESSION['user_id']);
$orders = $order->getUserOrders($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Sports Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .order-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            overflow: hidden;
        }
        .order-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            padding: 15px 20px;
        }
        .order-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .status-pending { background-color: #ffd23f; color: #000; }
        .status-processing { background-color: #667eea; color: #fff; }
        .status-shipped { background-color: #38b2ac; color: #fff; }
        .status-delivered { background-color: #48bb78; color: #fff; }
        .status-cancelled { background-color: #f56565; color: #fff; }
        .order-items {
            max-height: 200px;
            overflow-y: auto;
        }
        .tracking-step {
            position: relative;
            padding-left: 30px;
        }
        .tracking-step:before {
            content: '';
            position: absolute;
            left: 4px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e2e8f0;
        }
        .tracking-step:last-child:before {
            display: none;
        }
        .step-marker {
            position: absolute;
            left: 0;
            top: 0;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #667eea;
        }
        .step-active .step-marker {
            background: #48bb78;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">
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
                        <a class="nav-link active" href="orders.php">
                            <i class="fas fa-box me-1"></i>Orders
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            <i class="fas fa-shopping-cart me-1"></i>Cart
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">
                    <i class="fas fa-box me-2"></i>My Orders
                </h2>

                <?php if (empty($orders)): ?>
                <div class="card order-card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-box-open fa-3x mb-3 text-muted"></i>
                        <h5>No orders found</h5>
                        <p class="text-muted">You haven't placed any orders yet.</p>
                        <a href="explore.php" class="btn btn-primary">
                            <i class="fas fa-shopping-cart me-2"></i>Start Shopping
                        </a>
                    </div>
                </div>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <div class="card order-card">
                        <div class="order-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">Order #<?php echo $order['id']; ?></h5>
                                    <small>Placed on <?php echo date('F j, Y', strtotime($order['created_at'])); ?></small>
                                </div>
                                <div class="col-md-6 text-md-end">
                                    <span class="order-status status-<?php echo strtolower($order['status']); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6 class="mb-3">Order Items</h6>
                                    <div class="order-items">
                                        <?php foreach ($order['items'] as $item): ?>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                                <small class="text-muted">
                                                    Quantity: <?php echo $item['quantity']; ?>
                                                </small>
                                            </div>
                                            <div class="text-end">
                                                <h6 class="mb-0">₹<?php echo number_format($item['price'], 2); ?></h6>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <h6 class="mb-3">Order Details</h6>
                                    <p class="mb-2">
                                        <strong>Total Amount:</strong><br>
                                        ₹<?php echo number_format($order['total_amount'], 2); ?>
                                    </p>
                                    <p class="mb-2">
                                        <strong>Shipping Address:</strong><br>
                                        <?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?>
                                    </p>
                                    <?php if ($order['status'] !== 'cancelled'): ?>
                                    <div class="mt-3">
                                        <h6 class="mb-3">Order Tracking</h6>
                                        <?php
                                        $steps = [
                                            'pending' => 'Order Placed',
                                            'processing' => 'Processing',
                                            'shipped' => 'Shipped',
                                            'delivered' => 'Delivered'
                                        ];
                                        $currentStep = array_search($order['status'], array_keys($steps));
                                        ?>
                                        <?php foreach ($steps as $status => $label): ?>
                                        <div class="tracking-step mb-2 <?php echo array_search($status, array_keys($steps)) <= $currentStep ? 'step-active' : ''; ?>">
                                            <div class="step-marker"></div>
                                            <div class="ps-2">
                                                <small class="text-muted"><?php echo $label; ?></small>
                                            </div>
                                        </div>
                                        <?php endforeach; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>